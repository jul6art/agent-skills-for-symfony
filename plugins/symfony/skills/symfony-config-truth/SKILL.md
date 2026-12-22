---
name: symfony-config-truth
description: Finds the value a Symfony setting really has once bundles, environments and env vars are merged, and where it comes from. Use for any question about the current value of a setting in a project - is the session cookie secure, how long does it live, which cache, log level, timeout, parameter or service argument applies in production - and when a setting in YAML seems to be ignored.
---

# What is this setting really?

`config/packages/*.yaml` is only one of the inputs. A bundle can add configuration to another bundle, an environment can
override it, a compiler pass can change the result, and an env var is only read at runtime. Ask the application instead of
reading one file.

## 1. Choose the environment

The value is only true for one environment. If the question is about production, pass `--env=prod` to every command. The
question does not say? Answer for `prod`, and say when `dev` differs.

## 2. Ask for the merged value

```shell
bin/console debug:config <extension> [path] --env=prod                  # merged, bundle additions and defaults included
bin/console debug:config <extension> [path] --env=prod --resolve-env    # env vars replaced by their current value
bin/console debug:container --parameter=<name> --env=prod
bin/console debug:container <service> --env=prod                        # the argument that a service really gets
```

`--resolve-env` shows the env vars of **this machine**. For a deployed server, say which variable decides, not its local value.

## 3. Find where it comes from

In this order, stop when the value is explained:

1. `config/packages/<env>/*.yaml` and the `when@<env>` blocks;
2. `config/packages/*.yaml`, `config/services.yaml`;
3. a bundle: search `prependExtension`, `prependExtensionConfig` and `PrependExtensionInterface` in `vendor/` and `src/`;
4. a compiler pass that changes the definition after the configuration was read: search `CompilerPassInterface`;
5. the default of the bundle: `bin/console config:dump-reference <extension> <path>`.

A value written in the application wins over the one a bundle prepends.

## 4. Say when the setting is not the last word

A value can be overridden at runtime: `php.ini`, the web server, a proxy, an argument passed in the code. Search for one when the
setting has an equivalent there.

## Answer

The value, the environment, the file and line or the bundle that sets it, and how to change it. If the value in YAML is not the
one applied, say so first.

## Check

The value in your answer is the one a `debug:` command printed for that environment, not one you read in a file. If the
application does not boot, say that the value is unverified.
