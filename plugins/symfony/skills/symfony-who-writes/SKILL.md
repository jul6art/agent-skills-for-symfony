---
name: symfony-who-writes
description: Finds every code path that can change a Doctrine field or database column in a Symfony application, including the ones a search for its setter misses. Use whenever the question is what writes, sets, updates or resets a field, why a value changed on its own, or whether a property, column or setter is unused, dead or safe to drop - always before agreeing that nothing sets it.
---

# Who writes this field?

A search for `setX()` finds one kind of write out of five. "Nothing writes it" is only true once all five have been searched.

## 1. Name the target

Read the mapping and note:

- the property and its class, with parent classes, traits and embeddables;
- the **physical** column and table. `#[ORM\Column(name: ...)]` may share no letter with the property. Without a `name`,
  apply the naming strategy of `doctrine.orm`. `bin/console doctrine:mapping:describe 'App\Entity\X'` prints both.

## 2. Search the five families

Do all of them, even when the first one already gave an answer. Search `vendor/` too, not only `src/`.

| Family | What to search |
| --- | --- |
| **1. Setters and dynamic access** | `setX(`, adders, constructor, named constructors. Then what calls a setter without naming it: form types (field name, `property_path`), the serializer and its write groups, `PropertyAccessor`, `ObjectMapper`, import mappings in YAML or in the database, fixtures |
| **2. Bulk DQL** | `->update(` with `->set(`, `UPDATE App\\Entity`, and `->set(` with a **computed** name such as `'e.'.$field` |
| **3. Raw SQL** | the physical **column** name and the table name: `executeStatement`, `executeQuery`, `->update('table'`, `addSql` in migrations, `.sql` files, scripts |
| **4. Implicit writes** | property and column defaults, `#[ORM\PrePersist]`, `#[ORM\PreUpdate]`, entity listeners, Doctrine listeners (`onFlush`, `preUpdate`), traits, reflection, database triggers |
| **5. Outside `src/`** | installed bundles, the other applications and scripts that share the database, cron jobs |

For families 4 and 5, look for **generic** code, which never contains the name of the field:

```shell
bin/console debug:container --tag=doctrine.event_listener    # also: doctrine.orm.entity_listener
grep -rlE "createQueryBuilder|executeStatement|->update\(" vendor --include='*.php' | grep -vE '^vendor/(doctrine|symfony)/'
```

An attribute or an interface on the entity that comes from `vendor/` is a lead: open the code that reads it, and check
its default arguments.

## 3. Follow each hit to the end

For each hit, say who triggers it: a route, a command, a message, a cron. Code that nobody calls is not a writer, but say so.

⚠️ A bulk DQL or raw SQL update skips the unit of work: no lifecycle callback, no listener, no audit log built on Doctrine.
Say it for each one you found.

## 4. Answer

1. The writers: file and line, the value written, what triggers it.
2. The **searches done**, one line per family, including those that found nothing.
3. What could not be checked, such as other applications on the same database.

Write "I found no writer in these searches", never "nothing writes it", when family 5 could not be fully checked.

## Check

Search the physical column name once more over the whole project, `vendor/` included. Each hit must be in your answer, or be a
read.
