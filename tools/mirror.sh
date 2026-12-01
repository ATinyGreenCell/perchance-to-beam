#!/usr/bin/env bash
# Start / stop / status for the Wayback mirror.
# A wrapper exists for a boring but real reason: `pkill -f` matches the whole
# command line, so any shell command that both greps for the crawler's name
# and mentions its script path kills its own shell. Keep the name in here.
set -u
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SCRIPT="$ROOT/tools/wb_fetch.py"
PIDFILE="${BEAM_MIRROR_PID:-$ROOT/data/mirror.pid}"
LOG="${BEAM_MIRROR_LOG:-$ROOT/data/mirror.log}"

case "${1:-status}" in
  start)
    shift || true
    if [ -f "$PIDFILE" ] && kill -0 "$(cat "$PIDFILE")" 2>/dev/null; then
      echo "already running (pid $(cat "$PIDFILE"))"; exit 0
    fi
    nohup python3 -I "$SCRIPT" "$@" >>"$LOG" 2>&1 &
    echo $! > "$PIDFILE"
    echo "mirror started (pid $(cat "$PIDFILE")), log: $LOG"
    ;;
  stop)
    if [ -f "$PIDFILE" ] && kill -0 "$(cat "$PIDFILE")" 2>/dev/null; then
      kill "$(cat "$PIDFILE")"; sleep 2; rm -f "$PIDFILE"; echo "stopped"
    else echo "not running"; fi
    ;;
  status)
    if [ -f "$PIDFILE" ] && kill -0 "$(cat "$PIDFILE")" 2>/dev/null; then
      echo "running (pid $(cat "$PIDFILE"))"
    else echo "stopped"; fi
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
