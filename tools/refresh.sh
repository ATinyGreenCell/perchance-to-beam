#!/usr/bin/env bash
# Publish what the mirror has fetched: make the copies of the new files that
# the site serves (email addresses shortened), rebuild the search index, the
# archive listings and the homepage's figures, commit them to main and push,
# so the GitHub Pages site serves the new pages. Once the mirror has
# finished, it also packs the whole archive as a download (a GitHub release),
# once. Once installed, a systemd user timer runs it every six hours.
#
#   tools/refresh.sh run         refresh once, now (what the timer runs)
#   tools/refresh.sh install     install the timer and start it
#   tools/refresh.sh uninstall   stop the timer and remove it
#   tools/refresh.sh status      the timer, and what the last runs did
#
# A run commits only the files the build writes, and publishes nothing else.
# It stands aside, saying why in data/refresh.log, unless main is checked
# out, no other tracked file has uncommitted changes, and every commit on
# main that isn't on GitHub yet changes generated files only. It checks the
# new index with tools/check_index.mjs before committing it, and it won't
# push a commit whose author or committer email isn't a GitHub no-reply
# address.
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
LOG="$ROOT/data/refresh.log"
UNIT=beam-refresh
UNITDIR="${XDG_CONFIG_HOME:-$HOME/.config}/systemd/user"
# Everything the build writes. Nothing outside this list is ever committed.
GEN=(data/search data/archive data/catalogue.jsonl.gz data/pages.json index.html compendium archive/pub archive/access)
export GIT_TERMINAL_PROMPT=0     # fail, rather than wait for a password nobody will type

say() { printf '%s %s\n' "$(date '+%F %T')" "$*" | tee -a "$LOG"; }
indent() { sed -u 's/^/    /' | tee -a "$LOG"; }
pages() { python3 -I -c 'import json,sys; print(json.load(sys.stdin)["ndocs"])'; }
fmt() { python3 -I -c 'import sys; print(f"{int(sys.argv[1]):,}")' "$1"; }

run() {
  cd "$ROOT"
  if [ -f "$LOG" ] && [ "$(wc -l < "$LOG")" -gt 3000 ]; then
    tail -n 2000 "$LOG" > "$LOG.part" && mv "$LOG.part" "$LOG"
  fi
  exec 9> "$(git rev-parse --git-path beam-refresh.lock)"
  flock -n 9 || { say "skipped: another refresh is already running"; return 0; }

  # ------------------------------------------- stand aside for work in hand
  local branch f p
  branch=$(git symbolic-ref --quiet --short HEAD || echo "a detached HEAD")
  [ "$branch" = main ] || { say "skipped: $branch is checked out, not main"; return 0; }
  for f in MERGE_HEAD CHERRY_PICK_HEAD REVERT_HEAD BISECT_LOG rebase-merge rebase-apply; do
    if [ -e "$(git rev-parse --git-path "$f")" ]; then
      say "skipped: git is in the middle of something ($f)"; return 0
    fi
  done
  local others=()
  for p in "${GEN[@]}"; do others+=(":(exclude)$p"); done
  local dirty
  dirty=$(git status --porcelain --untracked-files=no -- . "${others[@]}")
  if [ -n "$dirty" ]; then
    say "skipped: uncommitted changes to $(printf '%s\n' "$dirty" | awk '{print $NF}' | head -3 | paste -sd' ')"
    return 0
  fi

  if ! timeout 120 git fetch --quiet origin main; then
    say "error: couldn't fetch main from GitHub"; return 1
  fi
  local counts ahead behind
  counts=$(git rev-list --left-right --count main...origin/main)
  ahead=${counts%%[[:space:]]*}; behind=${counts##*[[:space:]]}
  if [ "$ahead" -gt 0 ]; then
    # what main changed since it and GitHub's main last agreed: anything but
    # generated files is somebody's work, to be pushed by them
    if [ -n "$(git diff --name-only origin/main...main -- . "${others[@]}")" ]; then
      say "skipped: main has commits that aren't on GitHub yet; they're yours to push"; return 0
    fi
    if [ "$behind" -gt 0 ]; then
      say "error: main and GitHub's main have diverged; git pull --rebase joins them up again"; return 1
    fi
  elif [ "$behind" -gt 0 ]; then
    git merge --ff-only --quiet origin/main || { say "error: couldn't fast-forward main to GitHub's"; return 1; }
    say "brought main up to date with GitHub ($behind commit(s))"
  fi

  # ------------------------------------------------------------- build
  local before
  before=$(git show origin/main:data/search/meta.json 2>/dev/null | pages 2>/dev/null || echo 0)
  say "refresh: building from the mirror"
  if ! { python3 -I tools/extract.py &&
         python3 -I tools/build_copies.py &&
         python3 -I tools/build_access.py &&
         python3 -I tools/build_archive.py &&
         python3 -I tools/build_site.py &&
         python3 -I tools/catalogue.py export --if-new-urls; } 2>&1 | indent; then
    say "error: the build failed, so nothing was committed"; return 1
  fi

  if [ -n "$(git status --porcelain -- "${GEN[@]}")" ]; then
    if ! node tools/check_index.mjs 2>&1 | indent; then
      say "error: the new index failed its check, so nothing was committed"; return 1
    fi
    case "$(git config user.email)" in
      *@users.noreply.github.com) ;;
      *) say "error: this repository's user.email isn't a GitHub no-reply address, so nothing was committed"; return 1 ;;
    esac
    local now
    now=$(pages < data/search/meta.json)
    git add -A -- "${GEN[@]}"
    git commit --quiet \
      -m "Archive: publish what the mirror has fetched ($(fmt "$now") pages)" \
      -m "Rebuilt from the local mirror by tools/refresh.sh." -- "${GEN[@]}"
  elif [ "$ahead" -eq 0 ]; then
    say "nothing new to publish"; download; return 0
  fi

  # ------------------------------------------------------------- publish
  local bad
  bad=$(git log --format='%ae%n%ce' origin/main..main | grep -vc '@users\.noreply\.github\.com$' || true)
  if [ "$bad" != 0 ]; then
    say "error: a commit to be pushed carries an email that isn't a GitHub no-reply address; not pushing"; return 1
  fi
  # The copies make some pushes large: give a slow connection time.
  if ! timeout 2400 git push --quiet origin main 2>&1 | indent; then
    say "error: the push to GitHub failed; the commit is kept, and the next run pushes it"; return 1
  fi
  local after
  after=$(pages < data/search/meta.json)
  say "published $(git rev-parse --short HEAD): $(fmt "$after") pages in the search index (+$(fmt $((after - before))))"
  download
}

# Once the mirror has finished, the whole of it goes out as a GitHub release,
# for anyone to download and read offline (tools/package.py), once. It runs
# as a unit of its own, beam-release, because uploading a few GB can take
# longer than a refresh may.
download() {
  if systemctl --user is-active --quiet beam-release.service 2>/dev/null; then
    say "the download is still being packed or uploaded (journalctl --user -u beam-release)"; return 0
  fi
  python3 -I tools/package.py --due >/dev/null 2>&1 || return 0
  if systemd-run --user --unit=beam-release --collect --quiet --nice=10 \
       --property=OnFailure=beam-refresh-failure.service --working-directory="$ROOT" \
       python3 -I "$ROOT/tools/package.py" --publish --if-finished; then
    say "the mirror has finished: packing the whole archive as a download (journalctl --user -u beam-release)"
  else
    say "error: couldn't start packing the download"; return 1
  fi
}

install_timer() {
  mkdir -p "$UNITDIR"
  cat > "$UNITDIR/$UNIT.service" <<EOF
[Unit]
Description=Perchance To BEAM: publish what the mirror has fetched
Documentation=file://$ROOT/tools/refresh.sh
OnFailure=$UNIT-failure.service

[Service]
Type=oneshot
# The script stands aside on its own when main isn't checked out or has work
# in progress, and logs every run to $LOG.
ExecStart=$ROOT/tools/refresh.sh run
TimeoutStartSec=1h
Nice=10
IOSchedulingClass=idle
EOF
  cat > "$UNITDIR/$UNIT.timer" <<EOF
[Unit]
Description=Publish Perchance To BEAM's mirror every six hours

[Timer]
OnCalendar=*-*-* 00/6:40
# A run missed while the computer was off happens soon after it's back on.
Persistent=true
RandomizedDelaySec=15min

[Install]
WantedBy=timers.target
EOF
  cat > "$UNITDIR/$UNIT-failure.service" <<EOF
[Unit]
Description=Say that a Perchance To BEAM refresh failed
# Triggered by OnFailure= in $UNIT.service; not enabled on its own.

[Service]
Type=oneshot
ExecStart=/usr/bin/notify-send --app-name="Perchance To BEAM" -u critical "Perchance To BEAM: refresh failed" "Nothing new was published this time. The log says why: $LOG"
EOF
  systemctl --user daemon-reload
  systemctl --user enable --now "$UNIT.timer"
  echo "installed: $UNITDIR/$UNIT.{service,timer}"
  systemctl --user list-timers "$UNIT.timer" --no-pager | head -2
}

uninstall_timer() {
  systemctl --user disable --now "$UNIT.timer" 2>/dev/null || true
  rm -f "$UNITDIR/$UNIT.service" "$UNITDIR/$UNIT.timer" "$UNITDIR/$UNIT-failure.service"
  systemctl --user daemon-reload
  echo "removed the $UNIT timer"
}

status() {
  if systemctl --user is-enabled --quiet "$UNIT.timer" 2>/dev/null; then
    systemctl --user list-timers "$UNIT.timer" --all --no-pager | head -2
  else
    echo "the timer isn't installed (tools/refresh.sh install)"
  fi
  echo
  if [ -f "$LOG" ]; then echo "last runs ($LOG):"; tail -n 20 "$LOG"; else echo "no runs yet"; fi
}

case "${1:-}" in
  run) run ;;
  install) install_timer ;;
  uninstall) uninstall_timer ;;
  status) status ;;
  *) sed -n '2,18p' "$0" | sed 's/^# \{0,1\}//'; exit 2 ;;
esac
