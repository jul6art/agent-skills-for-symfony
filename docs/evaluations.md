# Evaluations

Measured on 2026-12-22 with Claude Code 2.1.355: the same requests, with the plugin and without it, three runs each.

- **Agents**: Claude Sonnet 5.6 and Claude Haiku 5.5. **Judge** for the graders that read an answer: Claude Sonnet 5.6.
- **Project**: a synthetic Symfony 8.2 shop of about 250 PHP files, with a third-party bundle and deliberate flaws. The release
  cases use a small bundle with two tagged states.
- A score is the share of checks passed, from 0 to 100 %.

## Published skills

Two requests per skill, six runs per column.

| Skill | Sonnet, without | Sonnet, with | Haiku, without | Haiku, with |
| --- | --- | --- | --- | --- |
| `symfony-config-truth` | 67 % | **100 %** | 0 % | **100 %** |
| `symfony-who-writes` | 89 % | **100 %** | 72 % | **100 %** |
| `symfony-entity` | 83 % | **100 %** | 61 % | **94 %** |
| `symfony-bundle-release` | 100 % | 100 % | 44 % | **100 %** |
| `symfony-deprecations` | 100 % | 100 % | 80 % | **97 %** |

With `symfony-deprecations`, the runs also cost about 20 % less with Sonnet and 60 % less with Haiku.

One more request per skill asks a general question where the skill has nothing to do. None of them started, in 30 runs.

## Not published

`symfony-voter-audit` scored 100 % with and without the skill on Sonnet, and 100 % against 94 % on Haiku: one check, in one run.
That is not a proof that it helps, nor that it does nothing: a small effect would not show here, and its cost per run was not
recorded. It is not published. It was loaded with the others during these runs.

## What this does not prove

- Few runs, few requests: read the large gaps, not the small ones.
- "No difference" means "no difference these runs could see". A skill that changes one run in ten shows nothing in six runs
  about half of the time (0.9^6 = 53 %), and in three runs about three times out of four (0.9^3 = 73 %).
- The cases and the skills have the same author, and the skills were corrected after a first round on the same cases. A real
  project will differ.
- A capable model on a small project often succeeds alone. On a first version of the shop, with some twenty files, almost every
  skill was useless.

## Run them again

See [CONTRIBUTING.md](../.github/CONTRIBUTING.md#running-the-evaluations).
