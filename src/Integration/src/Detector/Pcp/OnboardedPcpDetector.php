<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Pcp;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\IntegrationDetectorInterface;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\IntegrationConfig;

class OnboardedPcpDetector implements IntegrationDetectorInterface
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
        $threshold = IntegrationConfig::outdatedPcpBefore();
        if ($version === '' || version_compare($version, $threshold, '<')) {
            return new self(false);
        }

        $data = (array) get_option('woocommerce-ppcp-data-common', []);
        $merchantId = isset($data['merchant_id']) ? (string) $data['merchant_id'] : '';

        return new self($merchantId !== '');
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function integrationKey(): string
    {
        return DetectedIntegration::ONBOARDED_PCP;
    }
}
