<p align="center">
    <a href="https://devinthehood.com/"><img src="https://github.com/jul6art/symfony-skeleton-generator/blob/master/public/img/logo.png?raw=true" alt="logo dev in the hood" width="400"></a>
</p>

Agent Skills for Symfony
========================

<p align="left">
    <a href="https://opensource.org/licenses/MIT" target="_blank"><img src="https://img.shields.io/badge/License-MIT-yellow.svg" alt="License"></a>
    <img src="https://img.shields.io/static/v1?label=stable&message=unreleased&color=0ea5e9" alt="Version">
</p>

> **Status: not released yet.** The skills work and are measured; the first tag is still to come.

A coding agent knows Symfony. On a real project it still answers from one YAML file where a bundle has the last word, picks a
version number without reading the breaking changes, or agrees that nothing writes a field after looking for its setter.

These skills correct those habits, one by one. They teach the documented practices of Symfony, Doctrine, PHPUnit and SemVer, and
nothing else: no personal conventions, no package to adopt.

Requirements
------------

- [Claude Code](https://claude.com/claude-code), or any agent supported by [Symfony AI Mate](https://symfony.com/doc/current/ai/components/mate.html)
- A Symfony project. No other package is needed.

Installation
------------

### Claude Code

```
/plugin install symfony --marketplace jul6art/agent-skills-for-symfony
```

### Symfony AI Mate

```shell
composer require --dev jul6art/agent-skills-for-symfony
vendor/bin/mate discover
```

Skills
------

They start by themselves when a request matches. You can also call one by name, such as `/symfony:symfony-config-truth`.

| Skill | What it does | Ask, for instance |
| --- | --- | --- |
| `symfony-config-truth` | Finds the value a setting really has, and what sets it | "How long does the session cookie live in production?" |
| `symfony-who-writes` | Finds every write to a field: DQL, raw SQL, callbacks, bundles | "Can I drop `Order::$archived`?" |
| `symfony-entity` | Adds an entity or a field with the generators the project has | "Add a Coupon entity with its admin screens" |
| `symfony-deprecations` | Removes deprecations at their source, hidden ones included | "Get this project ready for Symfony 9" |
| `symfony-bundle-release` | Deduces the version number from the real changes | "What should the next version of this bundle be?" |

Nothing is tagged, pushed or run on a shared database without your agreement.

Does it help?
-------------

Each skill was measured on a synthetic shop of about 250 PHP files, with and without the skill, three runs per request. A
score is the share of checks passed.

| Skill | Sonnet 5.6, without → with | Haiku 5.5, without → with |
| --- | --- | --- |
| `symfony-config-truth` | 67 % → **100 %** | 0 % → **100 %** |
| `symfony-who-writes` | 89 % → **100 %** | 72 % → **100 %** |
| `symfony-entity` | 83 % → **100 %** | 61 % → **94 %** |
| `symfony-bundle-release` | 100 % → 100 % | 44 % → **100 %** |
| `symfony-deprecations` | 100 % → 100 % | 80 % → **97 %** |

The smaller the model, the more they help. The method, its limits, and the skill that was **not** published because it proved
nothing: [docs/evaluations.md](docs/evaluations.md).

Quality assurance
-----------------

```shell
tools/check.sh         # manifests, skill headers, evaluation cases
```

The evaluations (`claude plugin eval`) call a model: they run before a release, not on every commit.

Contributing
------------

Bug reports and pull requests are welcome: read [CONTRIBUTING.md](.github/CONTRIBUTING.md) first. For a security problem,
follow [SECURITY.md](.github/SECURITY.md) instead of opening an issue.

This is an independent project. It is not affiliated with Symfony SAS, Anthropic or the Doctrine project.

License
-------

agent-skills-for-symfony is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

&copy; 2026 [Jul6Art](https://devinthehood.com/)
