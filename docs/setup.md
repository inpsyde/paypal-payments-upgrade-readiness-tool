# Setup

One time configuration and installation steps.

## 1. Authentication

In case you haven't done so already, you need to supply your [packagist token](https://packagist.com/orgs/inpsyde) so the dev container can pull from our private repositories.

Hardlink your Composer auth.json (located at `~/.config/composer/auth.json` or `~/.composer/auth.json`) to `~/.ddev/homeadditions/.composer/auth.json`:

```shell
cd ~/.ddev/homeadditions
mkdir .composer
ln ~/.composer/auth.json .composer/auth.json
```

Then restart DDEV (if it was running).

## 2. Start DDEV

We use DDEV to set up a local system.

```shell
# Creates containers and installs WordPress.
ddev start

# (Re)installs composer & npm packages.
ddev npm run setup
```

## 3. PhpStorm: Docker Setup

Go to "Settings > PHP":

1. Click "..." next to CLI Interpreter
2. Create a new entry, choose "From Docker, Vagrant, VM ..."
3. Select the provider "Docker"
    - Server: "Docker" _(you might need to create this once)_
    - Image name: `ddev/ddev-webserver:...`
    - PHP interpreter path: `php`
4. Fill in the remaining Interpreter details
    - Name: `Via Docker`
    - Verify the PHP version shows `7.4.*`

## 4. PhpStorm: Xdebug configuration

Before using Xdebug, you need to complete a one-time configuration in PhpStorm:

Add a new entry in "Settings > PHP > Servers":

- Name: `wc-pp-upgrade`
- Host: `wc-pp-upgrade.ddev.site`
- Port: `80`
- Debugger: `Xdebug`
- Map your local root folder to `/var/www/html/.ddev/wordpress/wp-content/plugins/wc-pp-upgrade`
