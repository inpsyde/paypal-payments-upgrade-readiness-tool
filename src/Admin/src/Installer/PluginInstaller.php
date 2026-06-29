<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Installer;

class PluginInstaller
{
    public const PLUGIN_SLUG = 'woocommerce-paypal-payments';
    public const PLUGIN_FILE = 'woocommerce-paypal-payments/woocommerce-paypal-payments.php';

    private \Plugin_Upgrader $upgrader;

    public function __construct(\Plugin_Upgrader $upgrader)
    {
        $this->upgrader = $upgrader;
    }

    public function install(): bool
    {
        $api = plugins_api(
            'plugin_information',
            ['slug' => self::PLUGIN_SLUG, 'fields' => ['sections' => false]]
        );

        if (is_wp_error($api) || !is_object($api)) {
            return false;
        }

        $apiData = (array) $api;
        $downloadLink = isset($apiData['download_link']) ? (string) $apiData['download_link'] : '';

        if ($downloadLink === '') {
            return false;
        }

        $result = $this->upgrader->install($downloadLink);

        if (is_wp_error($result) || $result !== true) {
            return false;
        }

        return !is_wp_error(activate_plugin(self::PLUGIN_FILE));
    }

    public function update(): bool
    {
        $result = $this->upgrader->upgrade(self::PLUGIN_FILE);

        if (is_wp_error($result) || $result !== true) {
            return false;
        }

        return !is_wp_error(activate_plugin(self::PLUGIN_FILE));
    }
}
