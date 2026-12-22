---
name: symfony-bundle-release
description: Checks and prepares the release of a Symfony bundle or PHP package, from the real difference with the last tag, covering the version number, backward compatibility, changelog, upgrade notes. Use when asked to release, tag or publish a new version of a bundle, to choose its next version number, or whether a change breaks compatibility.
---

# Release a bundle

The version number is a promise to people whose code you cannot see. Deduce it from the code, not from the commit messages.

## 1. Read what changed

```shell
git status --short                                  # must be empty
git describe --tags --abbrev=0
git diff <last tag>..HEAD -- src config templates composer.json
```

## 2. Look for breaks

Each of these breaks somebody, whatever its commit says:

- **PHP**: a public or protected class, method, constant or argument removed or renamed; a new required argument; a new method on
  an interface; a narrower parameter type, a wider or added return type; a class turned `final` or `readonly`. Code marked
  `@internal` does not count.
- **Configuration**: an option renamed or removed, a **default changed**, a stricter validation.
- **Container**: a public service id, alias or parameter renamed or removed, a tag no longer read.
- **Templates and assets**: a template or a block renamed, a variable no longer passed. Applications override them.
- **Routes, commands, events**: a name or an option changed.
- **Database**: a mapping change, which forces a migration on every application.
- **Requirements**: a dropped PHP or Symfony version is not a break under SemVer when Composer can keep the old release,
  but it goes in the notes and never in a patch release.

## 3. Choose the number

Semantic Versioning: break → major, addition or deprecation → minor, fix → patch. Before 1.0, a break → minor.

If the requested number does not fit, say so **before** doing anything, and offer the two ways out: the next major, or
keeping compatibility. Compatibility is usually cheap: keep the old name, call `trigger_deprecation()`, remove it in the
next major.

## 4. Prepare

- `CHANGELOG.md`: written for users, breaks first.
- `UPGRADE-X.0.md` for a major: before and after, for each break.
- Every place that writes the version: README badge, `branch-alias` in `composer.json`, documentation. No `version` key in
  `composer.json`: the tag gives it.
- `composer validate --strict`, tests on the **lowest** dependencies too (`composer update --prefer-lowest --prefer-stable`, then
  restore).

The commit that the tag points at contains all of this. Do not tag and do not push without an explicit yes: a published tag
cannot be moved safely.

## Check

`git diff <last tag>..HEAD` once more: each break found in step 2 is in the notes, or was undone. Show the user the number, the
reason, the notes, and the exact commands that remain.
