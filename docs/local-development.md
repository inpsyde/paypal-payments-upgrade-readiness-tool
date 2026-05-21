# Local development

Local development uses DDEV. This page is an index; see the linked docs for details.

- **[Setup](setup.md):** one-time configuration (Composer auth, DDEV start, PhpStorm).
- **[Scripts](scripts.md):** daily commands (Xdebug, WP-CLI, lint, tests).

## Project details

- PHP Version: 7.4
- Dev domain: <https://wc-pp-upgrade.ddev.site>

### Relevant DDEV files

| File                                  | Purpose                                                      |
|---------------------------------------|--------------------------------------------------------------|
| `.ddev/config.yaml`                   | Main DDEV configuration                                      |
| `.ddev/docker-compose.wp-plugin.yaml` | Mount the plugin                                             |
| `.ddev/commands/setup.sh`             | Download & install WordPress (automatically on `ddev start`) |
| `wp-cli.yml`                          | Configure the `wp` command                                   |
