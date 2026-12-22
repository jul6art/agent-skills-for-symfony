---
name: symfony-voter-audit
description: Audits the access control of a Symfony application route by route, from the router and the security configuration rather than from the controllers alone. Use when asked whether routes, admin pages, API endpoints or actions are protected, to review voters, roles, IsGranted or access_control rules, or for an authorization check before a release.
---

# Is every route protected?

Reading the controllers misses the routes that have none in `src/`, the rules that only cover some HTTP methods, and the
permissions that no voter knows.

## 1. List the routes that exist

```shell
bin/console debug:router --env=prod --show-controllers --format=json
```

Start from this list, not from `src/Controller`. Routes also come from bundles, route loaders and YAML. Every route must end up
in the answer or in a group of it, `vendor/` ones included.

## 2. Find what protects each one

| Layer | What to read |
| --- | --- |
| Firewall | `security.firewalls`: `security: false`, or a pattern that does not match, means that nothing is checked |
| `access_control` | the **first** matching rule wins. Read `path`, but also `methods`, `ips`, `host`, `port`: a rule with `methods: [GET]` leaves `POST` open |
| Controller | `#[IsGranted]` on the class and the method, `denyAccessUnlessGranted()`, `isGranted()` in the body |
| Elsewhere | a `kernel.controller` listener, the `security` option of an API resource |

Try the real rule instead of reading the regular expression: `path: ^/admin` also matches `/administration`, and `^/admin/` does
not match `/admin`.

## 3. Check that the permission means something

- For each attribute that is not `ROLE_*`, `PUBLIC_ACCESS` or `IS_*`, find the voter whose `supports()` accepts it,
  **with that subject**. If none does, everybody is refused, administrators included: a typo or a missing voter.
- For each voter, find who asks for its attributes. A voter that nobody calls protects nothing.
- `voteOnAttribute()` must look at the subject when the decision depends on it.

## 4. Look for the missing owner

A route with an identifier (`/orders/{id}`) and only a role check lets any user read the object of another one. Check that the
subject is passed to `isGranted()`, or that the query filters on the user.

## 5. Report

One table: route, methods, what protects it, verdict. Then the problems, most serious first, each with its file and line and the
smallest fix:

1. reachable without any check, and it changes data;
2. reachable without any check, and it shows data;
3. any user reaches the data of another one;
4. refused to everybody by mistake.

List the routes that are public on purpose, so that the reader can disagree.

Audit only: change no code unless asked.

## Check

The number of routes in the report equals the number `debug:router` printed, without the `_profiler`, `_wdt` and `_error` ones. For a
hole you report, a functional test with an anonymous client proves it: `301`, `302`, `401` and `403` are refusals, anything else is
not.
