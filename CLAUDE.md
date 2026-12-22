# CLAUDE.md

Agent skills for Symfony: Markdown and evaluation cases, no application code. Public package, MIT license.

## Rules

- **Generic**: practices documented by Symfony and its ecosystem, nothing else. No name of a project, a client or a person.
- **Standalone**: no skill needs a particular package. It looks for what the project offers, then falls back to Symfony.
- **Measured**: a skill that does no better than the agent alone is not published. It stays in `drafts/`.
- Everything is in English: skills, documentation and commit messages.
- One intent per commit, [Conventional Commits](https://www.conventionalcommits.org/).

## Where things are

| Path | Content |
|---|---|
| `.claude-plugin/marketplace.json` | the plugin marketplace |
| `plugins/symfony/` | the skills and their evaluation cases |
| `plugins/symfony/evals/fixtures/` | the synthetic project of the evaluations: its traps are deliberate |
| `drafts/` | written, not proven yet |
| `composer.json` | for Symfony AI Mate only: there is no PHP code to load |

## Before a commit

`tools/check.sh` must end with `OK`. It checks the manifests, the front matter, the length and the neutrality of the
skills. It does not judge whether they help: [the evaluations](docs/evaluations.md) do.

## Good to know

- The **description** triggers a skill, not its content. A skill that fires when it should not costs more than it brings.
- Run every command a skill quotes once on the synthetic project.
- A small judge model gets it wrong: read the answer before believing a failure.
