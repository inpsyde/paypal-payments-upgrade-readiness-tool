<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Pcp;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\IntegrationDetectorInterface;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\IntegrationConfig;

class CurrentPcpDetector implements IntegrationDetectorInterface
{
    private bool $active;

    public function __construct(bool $active)
    {
        $this->active = $active;
    }

    public static function create(): self
    {
        if (!file_exists(WP_PLUGIN_DIR . '/' . IntegrationConfig::pcpPluginFile())) {
            return new self(false);
        }

        $version = (string) get_option('woocommerce-ppcp-version', '');
        $active = $version !== ''
            && version_compare($version, IntegrationConfig::outdatedPcpBefore(), '>=');

        return new self($active);
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function integrationKey(): string
    {
        return DetectedIntegration::CURRENT_PCP;
    }
}
