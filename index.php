<?php

/**
 * @phpcs disable
 *
 * Plugin Name:       PayPal Payments Upgrade Readiness Tool
 * Plugin URI:        https://syde.com
 * Description:       Guides merchants upgrading from legacy PayPal to WooCommerce PayPal Payments.
 * Version: 1.2.0+develop.223bb39
 * SHA: 223bb398612c98baec6aa033cd0137e8b8b70939
 * Author:            Syde GmbH
 * Author URI:        https://syde.com/
 * Update URI:        false
 * License:           GPL-2.0-or-later
 * Text Domain:       paypal-payments-upgrade-readiness-tool
 * Domain Path:       /languages
 * Requires Plugins:  woocommerce
 * Requires at least: 6.0
 * Requires PHP:      7.2
 * WC requires at least: 5.5
 * WC tested up to:   10.6
 *
 * @phpcs:enable
 */

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool;

// phpcs:disable PSR1.Files.SideEffects

use Inpsyde\Modularity\Package;
use Inpsyde\Modularity\Properties\PluginProperties;
use Throwable;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\AdminModule;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\EnvironmentModule;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\IntegrationModule;

/**
 * Display an error message in the WP admin.
 */
function errorNotice(string $message): void
{
    add_action(
        'all_admin_notices',
        static function () use ($message) {
            $class = 'notice notice-error';
            printf(
                '<div class="%1$s"><p>%2$s</p></div>',
                esc_attr($class),
                wp_kses_post($message)
            );
        }
    );
}

/**
 * Handle any exception that might occur during plugin setup.
 */
function handleException(Throwable $throwable): void
{
    do_action('inpsyde.paypal-payments-upgrade-readiness-tool.critical', $throwable);

    errorNotice(
        sprintf(
            '<strong>Error:</strong> %s <br><pre>%s</pre>',
            $throwable->getMessage(),
            $throwable->getTraceAsString()
        )
    );
}

/**
 * Provide the plugin instance.
 *
 * @link https://github.com/inpsyde/modularity#access-from-external
 */
function plugin(): Package
{
    static $package;
    if (!$package) {
        $properties = PluginProperties::new(__FILE__);
        $package = Package::new($properties);
    }

    return $package;
}

/**
 * Initialize the plugin.
 *
 * @throws Throwable
 */
function initialize(): void
{
    try {
        if (is_readable(__DIR__ . '/vendor/autoload.php')) {
            /** @noinspection PhpIncludeInspection */
            include_once __DIR__ . '/vendor/autoload.php';
        }

        plugin()
            ->addModule(new UpgradeReadinessToolModule())
            ->addModule(new EnvironmentModule())
            ->addModule(new IntegrationModule())
            ->addModule(new AdminModule())
            ->boot();
    } catch (Throwable $throwable) {
        handleException($throwable);
    }
}

/**
 * Declare compatibility with WooCommerce HPOS and Cart/Checkout Blocks so that
 * WooCommerce does not flag this plugin as incompatible in its feature notices.
 */
add_action(
    'before_woocommerce_init',
    static function (): void {
        if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                'custom_order_tables',
                __FILE__,
                true
            );
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                'cart_checkout_blocks',
                __FILE__,
                true
            );
        }
    }
);

add_action('plugins_loaded', __NAMESPACE__ . '\\initialize');
