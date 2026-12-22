# Security Policy

## Supported versions

Only the latest release gets security fixes. Upgrade to it before reporting, in case the problem is already gone.

## What is in scope

`jul6art/agent-skills-for-symfony` is a development tool. These matter most:

* **A skill that makes an agent do harm**: a destructive command without a confirmation, a check that is skipped.
* **A script** shipped in a skill that sends anything over the network.

Out of scope: vulnerabilities in Symfony, Doctrine, Claude Code or any other third-party package. Report those to the
project that owns the code.

## Reporting a vulnerability

**Do not open a public issue for a security problem.**

Use [GitHub's private vulnerability reporting](https://github.com/jul6art/agent-skills-for-symfony/security/advisories/new) (the **Security**
tab, then *Report a vulnerability*). Only you and the maintainers can read it.

<!-- Private reporting has to be switched on once per repository:
     gh api -X PUT repos/jul6art/agent-skills-for-symfony/private-vulnerability-reporting -->

Please include the version, the shortest reproduction you have, and what an attacker gains.

## What to expect

* An acknowledgement within **7 days**, an assessment within **14 days**.
* For an accepted report: a fix, a [security advisory](https://github.com/jul6art/agent-skills-for-symfony/security/advisories), and credit
  unless you ask otherwise.

This project runs no bug-bounty programme and offers no payment.
