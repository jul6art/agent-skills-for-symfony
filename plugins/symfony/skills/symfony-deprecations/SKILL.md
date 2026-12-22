---
name: symfony-deprecations
description: Removes the deprecations of a Symfony application at their source, before a major upgrade or when a test run or a log reports them. Use when asked to fix or clean up deprecations, to prepare for the next major version of Symfony, or when a build fails on "Since symfony/... is deprecated".
---

# Remove deprecations

The goal is code that no longer calls deprecated APIs, not a quieter log.

## 1. Collect them all

One source is not enough: each sees deprecations the others miss.

```shell
rm -rf var/cache/dev var/cache/test
bin/console cache:clear 2>&1 | grep -i deprecat        # compilation of the container
bin/console debug:container --deprecations             # the same, recorded by the container
bin/console lint:container
vendor/bin/phpunit --display-all-issues                # runtime
```

- PHPUnit hides some of them: look for `ignoreIndirectDeprecations`, `ignoreSuppressionOfDeprecations`, a baseline, and
  `SYMFONY_DEPRECATIONS_HELPER`. Deprecations of the container only show with a **cold** cache.
- Code that no test runs reports nothing, and neither does a class that is only named in YAML. Look for the classes that are
  deprecated as a whole:

  ```shell
  names=$(mktemp)
  grep -rl '^trigger_deprecation(' vendor --include='*.php' | while read -r f; do
      echo "$(sed -n 's/^namespace \(.*\);/\1/p' "$f")\\$(basename "$f" .php)"
  done | sort -u > "$names"
  grep -rnFf "$names" src config templates
  ```

  For a deprecated method, option or tag, read the `CHANGELOG.md` of the installed components.

## 2. Sort them

| Caller | What to do |
| --- | --- |
| your code | fix it |
| an installed package | update it: `composer outdated`. No release fixes it yet? Report it upstream, and tell the user |

The caller is in the stack trace, not in the message. Two callers can produce the same message, but a class or an interface only
triggers it the **first** time it is loaded: after a fix, look again, another caller may take its place.

## 3. Fix

1. Read the message and the deprecated code in `vendor/`: `@deprecated` and `trigger_deprecation()` name the replacement
   **of the installed version**. Do not rely on memory.
2. Many to fix, and Rector is installed? Run its Symfony sets with `--dry-run` first, and read the diff. It does not
   touch YAML or Twig.
3. One kind of deprecation at a time, tests in between.

**Never** make a deprecation disappear without fixing it: no `@`, no lowered `error_reporting`, no baseline, no lowered
threshold, no removed `failOnDeprecation`, no change in `vendor/`.

## Check

Run step 1 again, cache deleted. What is left comes from packages, and your answer lists it: message, package, whether a newer version
fixes it. The behaviour did not change: same routes in `debug:router`, tests still pass.
