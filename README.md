# WPDI Playground

Hands-on demo for the [WPDI](https://github.com/stracker-phil/wpdi) dependency injection library. Clone, install, run — evaluate WPDI in under 5 minutes.

The demo plugin generates a random 1789 census record via a WP-CLI command, showcasing autowiring, interface bindings, singletons, and chained dependencies inside a real WordPress environment managed by DDEV.

## Quick Start

```bash
cd demo-plugin && composer install

ddev start
ddev wp plugin activate wpdi-playground

# Generate a census record
ddev wp census             # prompts for a name interactively
ddev wp census --name=Marie

# Explore the container
ddev wp di list
ddev wp di inspect Runner
ddev wp di compile
ddev wp di clear
```

## What It Shows

- **Autowiring** — `CharacterFactory` and its four leaf services are resolved with zero configuration
- **Interface binding** — `RandomizerInterface` is bound to `Randomizer` in `wpdi-config.php`
- **Singleton** — all services share the same `Randomizer` instance for one consistent RNG per run
- **Chained dependencies** — `Runner → CharacterFactory → CityRegistry / ClassRegistry / FateEngine / NameGenerator`
- **WP-CLI integration** — the composition root lives inside a `WP_CLI` command class

## How It Works

`wpdi-playground.php` is the plugin entry point. It registers the `wp census` command and the built-in `wp di` commands. When `wp census` runs, `Commands\Census` instantiates `Scope`, which acts as the composition root: WPDI loads `wpdi-config.php` for interface bindings, auto-discovers all classes under `src/`, and autowires the full dependency tree.

## Requirements

- [DDEV](https://ddev.com)
- Docker

## Local WPDI Development

The demo uses a Composer [path repository](https://getcomposer.org/doc/05-repositories.md#path) pointing to `../../wpdi`. Clone the WPDI repo as a sibling directory to get a symlinked local checkout:

```
parent/
  wpdi/               # WPDI library checkout
  wpdi-playground/    # This repo
```
