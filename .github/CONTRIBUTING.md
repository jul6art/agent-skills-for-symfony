# Contributing to `jul6art/agent-skills-for-symfony`

Read the [README](../README.md) first: it says what this project is for.

## Before you open anything

* **Bug**: open an [issue](https://github.com/jul6art/agent-skills-for-symfony/issues/new/choose) with the smallest case that shows it.
* **New skill**: open an issue first. It is cheaper to discuss before the code than after.
* **Security problem**: do not open an issue. Follow [SECURITY.md](SECURITY.md).

## Setting up

```bash
git clone https://github.com/jul6art/agent-skills-for-symfony.git
cd agent-skills-for-symfony
claude --plugin-dir plugins/symfony
```

You need Claude Code.

## The quality gate

```bash
tools/check.sh
```

It checks the manifests, the header and the length of each skill, and that no skill names a package of the author.

## Rules

1. **Generic only.** A skill teaches what the documentation of Symfony, Doctrine, PHPUnit or SemVer supports. The habits of a
   person, a team or a company do not belong here.
2. **A skill must earn its place.** It comes with evaluation cases, and the agent does better with it than without it: a
   higher score, or the same score for a clearly lower cost. One check that moves in one run is not enough.
3. **No package is required.** A skill looks at what the project has, and falls back on Symfony.
4. **A skill ends with a check**: a command, and what it must show. Every command it names has been run once.
5. **Under 200 lines.** Details go in `references/`, read on demand.

## Running the evaluations

They need PHP 8.4 with `pdo_sqlite`, Composer and Claude Code. They call a model, on your account.

```bash
plugins/symfony/evals/fixtures/install.sh     # once
claude plugin eval plugins/symfony --scaffold --allow-tools Bash Write Edit --judge-model claude-sonnet-5-6 --max-cost-usd 10
```

`evals/fixtures/shop` is a synthetic application. **Its flaws are deliberate**: do not fix them, and do not copy its code.

## Pull requests

* One subject per pull request, with the [template](pull_request_template.md) filled in.
* Commit messages follow [Conventional Commits](https://www.conventionalcommits.org/).
* The README changes in the same pull request as what it describes.
* A bug fix comes with the test that fails without it.

## Code of conduct

Participation is covered by our [Code of Conduct](CODE_OF_CONDUCT.md).

## License

Contributions are accepted under the [MIT license](../LICENSE) that covers this repository.
