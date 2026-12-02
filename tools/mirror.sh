#!/usr/bin/env bash
# Start / stop / status for the Wayback mirror.
# A wrapper exists for a boring but real reason: `pkill -f` matches the whole
# command line, so any shell command that both greps for the crawler's name
# and mentions its script path kills its own shell. Keep the name in here.
#
# The crawl takes days, so where a systemd user manager is available it runs as
# a transient user unit: launched that way it outlives the terminal or session
# that started it (and, with lingering enabled, logging out). It does not
# survive a reboot -- `start` again and it resumes where it stopped.
set -u
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SCRIPT="$ROOT/tools/wb_fetch.py"
PIDFILE="${BEAM_MIRROR_PID:-$ROOT/data/mirror.pid}"
LOG="${BEAM_MIRROR_LOG:-$ROOT/data/mirror.log}"
UNIT="${BEAM_MIRROR_UNIT:-beam-mirror}"

have_systemd() {
  command -v systemd-run >/dev/null 2>&1 && systemctl --user show-environment >/dev/null 2>&1
}
unit_active() { have_systemd && systemctl --user is-active --quiet "$UNIT"; }
# A pid file can outlive its process and the number be reused after a reboot,
# so a live pid only counts if it is actually the crawler.
pid_alive() {
  [ -f "$PIDFILE" ] || return 1
  local pid; pid="$(cat "$PIDFILE")"
  [ -n "$pid" ] && [ "$pid" != 0 ] && grep -qa "wb_fetch.py" "/proc/$pid/cmdline" 2>/dev/null
}
running() { unit_active || pid_alive; }

case "${1:-status}" in
  start)
    shift || true
    if running; then echo "already running (pid $(cat "$PIDFILE" 2>/dev/null))"; exit 0; fi
    PY="$(command -v python3)"
    if have_systemd; then
      systemd-run --user --quiet --collect --unit="$UNIT" \
        -p WorkingDirectory="$ROOT" \
        -p StandardOutput="append:$LOG" -p StandardError="append:$LOG" \
        "$PY" -I "$SCRIPT" "$@" || exit 1
      systemctl --user show -p MainPID --value "$UNIT" > "$PIDFILE"
      echo "mirror started as user unit $UNIT (pid $(cat "$PIDFILE")), log: $LOG"
    else
      setsid nohup "$PY" -I "$SCRIPT" "$@" >>"$LOG" 2>&1 </dev/null &
      echo $! > "$PIDFILE"
      echo "mirror started (pid $(cat "$PIDFILE")), log: $LOG"
    fi
    ;;
  stop)
    if unit_active; then systemctl --user stop "$UNIT"; rm -f "$PIDFILE"; echo "stopped"
    elif pid_alive; then kill "$(cat "$PIDFILE")"; sleep 2; rm -f "$PIDFILE"; echo "stopped"
    else rm -f "$PIDFILE"; echo "not running"; fi
    ;;
  status)
    if running; then echo "running (pid $(cat "$PIDFILE" 2>/dev/null))"; else echo "stopped"; fi
    python3 - "$ROOT/data/archive.db" <<'PY'
import sqlite3, sys
c = sqlite3.connect(f"file:{sys.argv[1]}?mode=ro", uri=True)
tot = c.execute("select count(*) from items").fetchone()[0]
rows = dict(c.execute("select state,count(*) from items group by 1").fetchall())
b = c.execute("select sum(bytes) from items where state='ok'").fetchone()[0] or 0
done = sum(rows.get(k, 0) for k in ("ok", "dup", "stub"))
print(f"  {done}/{tot} resolved ({100*done/max(tot,1):.1f}%)  {b/1e6:.0f} MB")
print("  " + "  ".join(f"{k}={v}" for k, v in sorted(rows.items())))
PY
    ;;
  *) echo "usage: mirror.sh {start [args]|stop|status}"; exit 2;;
esac
