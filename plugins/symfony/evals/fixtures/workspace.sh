#!/usr/bin/env bash
# Fills the empty workspace of an evaluation run. Usage: workspace.sh shop|badge
set -euo pipefail
here="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

git_quiet() { git -c user.name=Eval -c user.email=eval@example.com -c commit.gpgsign=false -c tag.gpgsign=false "$@"; }

case "$1" in
    shop)
        [ -d "$here/shop/vendor" ] || { echo "Run evals/fixtures/install.sh first" >&2; exit 1; }
        # A copy-on-write clone where the file system has it: vendor/ is 50 MB.
        cp -cR "$here/shop/." . 2>/dev/null || cp -R "$here/shop/." .
        rm -rf packages var/cache var/log .phpunit.cache
        git init -q -b main && git add -A && git_quiet commit -qm "Shop"
        ;;
    badge)
        cp -R "$here/badge/1.2.0/." .
        git init -q -b main && git add -A && git_quiet commit -qm "Release 1.2.0" && git_quiet tag -a 1.2.0 -m 1.2.0
        cp -R "$here/badge/next/." .
        git add -A && git_quiet commit -qm "Add outline badges and tidy up the renderer"
        ;;
esac
