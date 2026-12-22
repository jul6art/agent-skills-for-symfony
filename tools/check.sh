#!/usr/bin/env bash
# The gate of this repository: manifests, skill headers, neutrality. No network, no model call.
set -euo pipefail
cd "$(dirname "$0")/.."

claude plugin validate .
for plugin in plugins/*/; do claude plugin validate "$plugin"; done

count=0
failed=0
while IFS= read -r skill; do
    count=$((count + 1))
    name="$(basename "$(dirname "$skill")")"
    head -1 "$skill" | grep -qx -- '---' || { echo "FAIL $skill: no front matter"; failed=1; }
    grep -qx "name: $name" "$skill" || { echo "FAIL $skill: name must be $name"; failed=1; }
    grep -q '^description: ' "$skill" || { echo "FAIL $skill: no description"; failed=1; }
    [ "$(wc -l < "$skill")" -le 200 ] || { echo "FAIL $skill: more than 200 lines"; failed=1; }
    # Generic only: no package, project or path of the author. See docs/adr/0103.
    if grep -niE 'jul6art|/Users/|/var/www' "$skill"; then echo "FAIL $skill: not generic"; failed=1; fi
    # Each skill has cases where it must fire, and one where it must not.
    fires=$(grep -lE "^tags: \\[$name, positive\\]" plugins/symfony/evals/*/prompt.md | wc -l)
    quiet=$(grep -lE "^tags: \\[$name, negative\\]" plugins/symfony/evals/*/prompt.md | wc -l)
    [ "$fires" -ge 2 ] && [ "$quiet" -ge 1 ] || { echo "FAIL $skill: evaluation cases missing"; failed=1; }
    grep -q "\`$name\`" README.md || { echo "FAIL $skill: not in the README"; failed=1; }
done < <(find plugins -name SKILL.md | sort)

[ "$failed" = 0 ] || exit 1
echo "OK: $count skill(s) checked"
