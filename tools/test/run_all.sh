#!/usr/bin/env bash
# Run every test suite. Point BEAM_TEST_MODULES at a node_modules containing
# jsdom and canvas to include the UI and archive suites; without it they skip.
set -u
set -o pipefail     # a suite's own exit status, not tail's
cd "$(dirname "$0")/../.."
fail=0
for t in test_sim test_models test_creature test_netlist test_presets test_ui test_archive; do
  printf '\n\033[1m### %s\033[0m\n' "$t"
  if node "tools/test/$t.mjs" 2>&1 | tail -n 40; then :; else fail=1; fi
done
for t in test_copies test_access; do
  printf '\n\033[1m### %s\033[0m\n' "$t"
  if python3 -I "tools/test/$t.py" 2>&1 | tail -n 40; then :; else fail=1; fi
done
echo
[ $fail -eq 0 ] && echo "ALL SUITES PASSED" || echo "SOME SUITES FAILED"
exit $fail
