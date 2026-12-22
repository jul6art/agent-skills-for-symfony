---
name: symfony-entity
description: Adds or changes a Doctrine entity in a Symfony application together with its migration, form, controller, access control, fixtures and tests, using the generators the project already has. Use when asked to add an entity, a field, a relation, a CRUD or admin screens for an entity.
---

# Add or change an entity

Most of this work is generated. Writing it by hand is slower and misses what the generator of the project knows.

## 1. Look at what the project generates

```shell
bin/console list --raw | grep -iE 'make|scaffold|generat|crud'
```

Prefer, in this order:

1. a command of the **application** or of an installed bundle, whatever its name: it carries the conventions of the project.
   Read its `--help` and its code first;
2. MakerBundle;
3. code by hand, following the closest existing entity.

Open one existing entity with its screens, and follow it: attribute style, constructor, namespaces, base classes, where
migrations live, how access is checked.

## 2. Write the entity

`make:entity` is interactive. When you cannot answer its questions, write the class by hand; the rest is still generated.

- Required data goes through the constructor when the other entities do so.
- Types: money in `decimal` or integer cents, never `float`; dates in `DateTimeImmutable`; closed lists in a PHP enum.
- `length` on strings, `unique` or an index for what is searched, validation constraints next to the mapping.
- A new **required** column on a table that already has rows needs a default or a migration in several steps.
- A relation: decide the owning side, `onDelete`, and whether the inverse side is needed at all.

## 3. Generate the migration, never write it

```shell
bin/console make:migration            # or doctrine:migrations:diff
```

Read it. It must contain your change **and nothing else**. Extra statements mean that the database and the mapping had already
drifted: remove them from this migration, and report the drift. Do not run it on a shared database.

## 4. Generate the rest

Only what was asked. Application command first, otherwise:

```shell
bin/console make:crud <Entity>        # controller, form, templates, and a test with --with-tests
bin/console make:voter <Entity>Voter  # when access depends on the object
bin/console make:fixtures
```

Then read the result as if somebody else wrote it. A generated controller has **no access control** unless the generator adds
it: put the same check as the neighbouring screens.

## Check

```shell
bin/console doctrine:schema:validate --skip-sync
bin/console lint:container
bin/console debug:router | grep -i <entity>
vendor/bin/phpunit
```

The mapping is valid, the routes exist, the tests pass. Tell the user which files were generated, by which command, and what you
changed after.
