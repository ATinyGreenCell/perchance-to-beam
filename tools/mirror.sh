#!/usr/bin/env bash
# Start / stop / status for the Wayback mirror.
#
#   tools/mirror.sh start [args]   crawl, resuming where it stopped (args go to wb_fetch.py)
#   tools/mirror.sh stop           stop crawling
#   tools/mirror.sh status         whether it's running, and how far the crawl has got
#   tools/mirror.sh install        run it as a service that also starts at boot
#   tools/mirror.sh uninstall      remove that service, which stops the crawl
#
# A wrapper exists for a boring but real reason: `pkill -f` matches the whole
# command line, so any shell command that both greps for the crawler's name
# and mentions its script path kills its own shell. Keep the name in here.
#
# The crawl takes days, so where a systemd user manager is available it runs as
# a user unit: launched that way it outlives the terminal or session that
# started it (and, with lingering enabled, logging out). On its own it doesn't
# survive a reboot -- `start` again and it resumes where it stopped. Installed,
# it does: at boot it waits for the network, then carries on with the arguments
# `start` was last given. `stop` then also keeps it from starting at boot, until
# the next `start`. A crash is retried five minutes later; finishing is not.
set -u
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SCRIPT="$ROOT/tools/wb_fetch.py"
PIDFILE="${BEAM_MIRROR_PID:-$ROOT/data/mirror.pid}"
LOG="${BEAM_MIRROR_LOG:-$ROOT/data/mirror.log}"
SAVED="$ROOT/data/mirror.args"      # the arguments `start` was last given, one a line
UNIT="${BEAM_MIRROR_UNIT:-beam-mirror}"
UNITFILE="${XDG_CONFIG_HOME:-$HOME/.config}/systemd/user/$UNIT.service"
PY="$(command -v python3)"

have_systemd() {
  command -v systemd-run >/dev/null 2>&1 && systemctl --user show-environment >/dev/null 2>&1
}
installed() { [ -f "$UNITFILE" ] && have_systemd; }
unit_active() { have_systemd && systemctl --user is-active --quiet "$UNIT"; }
# A pid file can outlive its process and the number be reused after a reboot,
# so a live pid only counts if it is actually the crawler. (Only a crawler
# started without systemd has one.)
pid_alive() {
  [ -f "$PIDFILE" ] || return 1
  local pid; pid="$(cat "$PIDFILE")"
  [ -n "$pid" ] && [ "$pid" != 0 ] && grep -qa "wb_fetch.py" "/proc/$pid/cmdline" 2>/dev/null
}
running() { unit_active || pid_alive; }
pid() {
  if unit_active; then systemctl --user show -p MainPID --value "$UNIT"; else cat "$PIDFILE" 2>/dev/null; fi
}
save_args() { if [ $# -gt 0 ]; then printf '%s\n' "$@"; fi > "$SAVED"; }

# At boot the network may not be up yet, and a crawler started without it
# would mark its first items as network failures, left until its next run.
wait_for_network() {
  local waited=
  until timeout 20 getent hosts web.archive.org >/dev/null 2>&1; do
    [ -n "$waited" ] || echo "$(date '+%F %T') mirror: waiting for the network"
    waited=1
    sleep 15
  done
  [ -z "$waited" ] || echo "$(date '+%F %T') mirror: the network is up"
}

start() {
  if running; then
    echo "already running (pid $(pid))"
    [ $# -eq 0 ] || echo "stop it first to start it with other arguments"
    return 0
  fi
  save_args "$@"
  if installed; then
    systemctl --user reset-failed "$UNIT" 2>/dev/null
    systemctl --user enable --now --quiet "$UNIT" || return 1
    echo "mirror started as user unit $UNIT (pid $(pid)); it starts at boot until you stop it. log: $LOG"
  elif have_systemd; then
    systemd-run --user --quiet --collect --unit="$UNIT" \
      -p WorkingDirectory="$ROOT" \
      -p StandardOutput="append:$LOG" -p StandardError="append:$LOG" \
      "$PY" -I "$SCRIPT" "$@" || return 1
    echo "mirror started as user unit $UNIT (pid $(pid)), log: $LOG"
  else
    setsid nohup "$PY" -I "$SCRIPT" "$@" >>"$LOG" 2>&1 </dev/null &
    echo $! > "$PIDFILE"
    echo "mirror started (pid $(cat "$PIDFILE")), log: $LOG"
  fi
}

stop() {
  local was=
  running && was=1
  if installed; then
    systemctl --user disable --now --quiet "$UNIT"
  elif unit_active; then
    systemctl --user stop "$UNIT"
  elif pid_alive; then
    kill "$(cat "$PIDFILE")"; sleep 2
  fi
  rm -f "$PIDFILE"
  if [ -n "$was" ]; then echo "stopped"; else echo "not running"; fi
  if installed; then echo "it won't start at boot until tools/mirror.sh start"; fi
}

install_unit() {
  have_systemd || { echo "install needs a systemd user manager (systemctl --user)"; return 1; }
  # (Earlier versions of this script kept a pid file for the unit too.)
  if pid_alive && ! unit_active; then
    echo "the mirror is running outside systemd (pid $(cat "$PIDFILE")); stop it first"; return 1
  fi
  rm -f "$PIDFILE"
  if unit_active && [ "$(systemctl --user show -p Transient --value "$UNIT")" = yes ]; then
    # A running transient unit of the same name hides the unit file until it
    # has stopped and been unloaded.
    echo "moving the running crawl into the service; it resumes where it stops"
    systemctl --user stop "$UNIT"
    local i
    for i in $(seq 50); do
      [ "$(systemctl --user show -p Transient --value "$UNIT")" = yes ] || break
      sleep 0.2
    done
  fi
  mkdir -p "$(dirname "$UNITFILE")"
  cat > "$UNITFILE" <<EOF
[Unit]
Description=Perchance To BEAM: mirror the BEAM web from the Wayback Machine
Documentation=file://$ROOT/tools/mirror.sh

[Service]
# Waits for the network, then becomes tools/wb_fetch.py with the arguments
# tools/mirror.sh start was last given; the crawl resumes where it stopped.
# tools/mirror.sh install wrote this file, and uninstall removes it.
ExecStart=$ROOT/tools/mirror.sh service
WorkingDirectory=$ROOT
StandardOutput=append:$LOG
StandardError=append:$LOG
# A crash is retried. Finishing the queue isn't, and neither is a stop.
Restart=on-failure
RestartSec=5min

[Install]
WantedBy=default.target
EOF
  systemctl --user daemon-reload
  systemctl --user reset-failed "$UNIT" 2>/dev/null
  systemctl --user enable --now --quiet "$UNIT" || return 1
  echo "installed $UNITFILE"
  echo "the mirror is running (pid $(pid)), and starts at boot until tools/mirror.sh stop"
  if [ "$(loginctl show-user "$(id -un)" -p Linger --value 2>/dev/null)" != yes ]; then
    echo "note: lingering is off, so it starts when you log in rather than at boot (loginctl enable-linger)"
  fi
}

uninstall_unit() {
  [ -f "$UNITFILE" ] || { echo "not installed"; return 0; }
  systemctl --user disable --now --quiet "$UNIT" 2>/dev/null
  rm -f "$UNITFILE"
  systemctl --user daemon-reload
  systemctl --user reset-failed "$UNIT" 2>/dev/null
  echo "removed $UNITFILE; the mirror is stopped, and tools/mirror.sh start runs it again (though not at boot)"
}

status() {
  local p
  if running; then
    p="$(pid)"
    if grep -qa "wb_fetch.py" "/proc/$p/cmdline" 2>/dev/null; then echo "running (pid $p)"
    else echo "waiting for the network (pid $p)"; fi
  elif installed; then
    case "$(systemctl --user is-active "$UNIT")" in
      activating) echo "restarting after a crash (see $LOG)" ;;
      failed) echo "stopped by a failure (see $LOG)" ;;
      *) if systemctl --user is-enabled --quiet "$UNIT"; then
           echo "not running: the crawler exited, as it does once nothing is left to fetch (see $LOG)"
         else echo "stopped"; fi ;;
    esac
  else
    echo "stopped"
  fi
  if installed; then
    if systemctl --user is-enabled --quiet "$UNIT"; then echo "  starts at boot"
    else echo "  won't start at boot until tools/mirror.sh start"; fi
  elif have_systemd; then
    echo "  doesn't start at boot (tools/mirror.sh install makes it)"
  fi
  python3 - "$ROOT/data/archive.db" <<'PY'
import signal, sqlite3, sys
signal.signal(signal.SIGPIPE, signal.SIG_DFL)   # `status | head` ends quietly
c = sqlite3.connect(f"file:{sys.argv[1]}?mode=ro", uri=True)
tot = c.execute("select count(*) from items").fetchone()[0]
rows = dict(c.execute("select state,count(*) from items group by 1").fetchall())
b = c.execute("select sum(bytes) from items where state='ok'").fetchone()[0] or 0
done = sum(rows.get(k, 0) for k in ("ok", "dup", "stub"))
print(f"  {done}/{tot} resolved ({100*done/max(tot,1):.1f}%)  {b/1e6:.0f} MB")
print("  " + "  ".join(f"{k}={v}" for k, v in sorted(rows.items())))
PY
}

case "${1:-status}" in
  start) shift; start "$@" ;;
  stop) stop ;;
  status) status ;;
  install) install_unit ;;
  uninstall) uninstall_unit ;;
  service)
    # What the installed unit runs: wait for the network, then become the
    # crawler, with the arguments `start` was last given.
    wait_for_network
    args=()
    if [ -f "$SAVED" ]; then mapfile -t args < "$SAVED"; fi
    echo "$(date '+%F %T') mirror: resuming${args[*]:+ with ${args[*]}}"
    exec "$PY" -I "$SCRIPT" "${args[@]}"
    ;;
  *) sed -n '2,8p' "$0" | sed 's/^# \{0,1\}//'; exit 2 ;;
esac
