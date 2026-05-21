# WordPress Plugin Template

DDEV configuration template for developing individual WordPress plugins

## Goals

* WordPress plugin repositories with a full-featured test environment
* Developer-friendly WooCommerce installation
* Not require an WP-specific files and folders under version control. Everything happens under `.ddev/wordpress` and is gitignored
* Enable PHPStorm integration and xDebug support

## Usage

Use this repository as a template when creating a new project

Then change `.ddev/config.yaml` to suit your project. You will probably need to at least modify the
 `name:` as well as the environment variables under `web_environment`

After your usual `ddev start`, you need to run `dddev orchestrate` once. This will install WordPress and configure the environment for you
To recreate your environment from scratch, use `ddev orchestrate -f|--force`

### Installing WooCommerce

Public releases of WooCommerce contain minified assets and no source maps. For this reason, we provide the `ddev build-wc` command 
which clones the woocommerce monorepo and builds the WooCommerce plugin in development mode, producing unconcatenated, unminified assets with source maps present.
This is done automatically during orchestration. If you wish to switch to a specific WooCommerce version, you can call `ddev build-wc <VERSION_OR_SHA>`

## Testing Webhooks/IPN

You can make your project publicly available using `ddev share`. For this, you need to have a tool called [`ngrok`](https://ngrok.com/) installed on your host machine. You also need to have an authentication token configured which requires setting up an account, see [ngrok's setup instructions](https://dashboard.ngrok.com/get-started)

With this in place, use the [`vendor/bin/ddev-share` command](https://github.com/inpsyde/ddev-tools?tab=readme-ov-file#automatic-db-replacements-for-ngrok) to make your project publicly accessible.
It will run `ddev share` and replace the domain in the WordPress database. Use Ctrl+C to revert the replacement.

If you want to use the same domain every time instead of the random domain generated on each ngrok execution,
create it in your ngrok account (one domain is [available in the free tier](https://ngrok.com/blog-post/free-static-domains-ngrok-users)) and create `.ddev/config.local.yaml` with content like this:

```yml
ngrok_args: --domain my-domain.ngrok-free.app
```

## Managing dependency conflicts

There is a ready-to-use (albeit basic) configuration for [PHP Scoper](https://github.com/humbug/php-scoper) to be found in `scoper.inc.php`.
It is built around the idea of scoping out the entire plugin to address common compatibility issues
with popular libraries.
If you wish to keep PSR interfaces unscoped, this is possible via further configuration options. Please refer to the official documentation linked above.

## E2E Testing using Playwright

This repository comes with a *batteries included* configuration for executing Playwright tests and accessing its UI.
Due to the fact that playwright's system dependencies are determined by the required version in your tests folder, they cannot be 
persistently shipped by the dockerfile. This is why we need to install them each time you `ddev re|start`. This is done automatically
by the config dropin `ddev/config.playwright-install.yaml`. If you wish to opt-out of this behaviour (and accept that you have to `ddev playwright-install` manually, see more on that below)
feel encouraged to remove the file in your project.

## Emails

DDEV contains built-in support of Mailpit - an email testing tool. It collects all sent emails and provides web-interface to browse them.
It doesn't require any additional setup and can be accessed at the website root on the port `8026` by default, so it will be 
`https://<PROJECT>.ddev.site:8026`.

For documentation and more details check the official [Mailpit website](https://mailpit.axllent.org/) and project [GitHub](https://github.com/axllent/mailpit). 

### Commands

#### `ddev playwright-install`

This command will install `playwright` and all dependencies in a Playwright folder defined by the environment variable `PLAYWRIGHT_TEST_DIR` of the `docker-compose.playwright.yaml` file. By default, `tests/Playwright` is used but you can modify this value to suit your needs.

**Before running this command**, ensure that you have a `package.json` file in the Playwright folder. You will find an example of such a file in the `tests/project_root/tests/Playwright`folder of this repository. You will also find an example of a `playwright.config.js` file.

If there is a `.env.example` file in the folder, it will be copied into a `.env` file (to be used with the `dotenv` package for example).

#### `ddev playwright`

You can run all the playwright command with `ddev playwright [command]`.

* To run playwright's test command: 

  ```bash
  ddev playwright test
  ```

* To run with the UI.

  ```bash
  ddev playwright test --headed
  ```

* To generate playwright report

  ```bash
  ddev playwright show-report --host 0.0.0.0
  ```

  and then browse to `https://<PROJECT>.ddev.site:9323`

### VNC server

When running in UI/headed mode, you can use the provided Kasmvnc service by browsing to `https://<PROJECT>.ddev.site:8444`

It could be also used to generate playwright code by browsing with the following command: 

```bash
ddev playwright codegen
```

### Other commands

As for any DDEV additional service, you can use the `ddev exec -s playwright [command]` snippet to run a command in the playwright container.

For example: 

* `ddev exec -s playwright yarn install --cwd ./var/www/html/yarn --force`
* `ddev exec -s playwright yarn --cwd /var/www/html/yarn test "__tests__/1-simple-test.js"`


### Creating a Package with Tag and Distribution

To create a package with a tag and distribution, follow the steps outlined in the `publish.yml` workflow. This workflow will help you publish a version with a tag. Here’s a step-by-step guide:

1. **Trigger the Workflow**:
   * Navigate to the GitHub Actions tab in your repository.
   * Manually trigger the `Create tag + dist artifact` workflow using the `workflow_dispatch` event.
   * Provide the necessary inputs:
     * `PACKAGE_VERSION`: The version of the release (optional).
     * `PRE_RELEASE`: The pre-release version of the release (optional).
     * `BUILD`: The build version of the release (optional).

2. **Workflow Execution**:
   * The workflow will generate the version and name of the release based on the provided inputs or the last release name if no inputs are provided.
   * It will extract the package name from `composer.json`.
   * A distribution URL will be generated for the release artifact.

3. **Artifact Creation**:
   * The workflow will create a plugin archive using the `build-plugin-archive.yml` reusable workflow.
   * The generated artifact will be downloaded and placed at the root level of the repository.

4. **Commit and Tag**:
   * The workflow will commit the changes and push the new tag to the repository.
   * A release will be created on GitHub with the generated artifact.

5. **Release**:
   * The workflow will determine if the release is a draft or a pre-release based on the provided inputs.
   * The release will be published on GitHub with the appropriate tag and artifact.

### Next Steps: Kubernetes Environments

After publishing the version with a tag, proceed to [the Kubernetes project](https://github.com/inpsyde/products-k8s-deployments) and follow the necessary steps to deploy or update your application with the new release. Ensure that your Kubernetes configurations are updated to use the newly created package version.

For detailed instructions on deploying to Kubernetes, refer to the [documentation specific to your Kubernetes project](https://github.com/inpsyde/products-k8s-deployments).
