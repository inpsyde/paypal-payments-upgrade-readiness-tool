<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityChecker;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\LegacyIntegrationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\ScenarioResolver;

class SnapshotBuilder
{
    private CompatibilityChecker $checker;
    private LegacyIntegrationDetector $detector;
    private ScenarioResolver $resolver;

    public function __construct(
        CompatibilityChecker $checker,
        LegacyIntegrationDetector $detector,
        ScenarioResolver $resolver
    ) {

        $this->checker = $checker;
        $this->detector = $detector;
        $this->resolver = $resolver;
    }

    public function build(): string
    {
        $detection = $this->detector->detect();
        $scenario = $this->resolver->resolve($detection);
        $checks = $this->checker->check();

        $lines = [
            '=== PayPal Payments Upgrade Readiness Snapshot ===',
            'Generated: ' . gmdate('Y-m-d H:i:s') . ' UTC',
            'Site:       ' . get_bloginfo('url'),
            '',
            '--- Environment ---',
        ];

        foreach ($checks as $check) {
            $status = $check->passes() ? '[PASS]' : '[FAIL]';
            $lines[] = sprintf(
                '%-12s %s (required: %s+) %s',
                $check->component() . ':',
                $check->detected(),
                $check->required(),
                $status
            );
        }

        $lines[] = '';
        $lines[] = '--- Detected Integrations ---';

        $integrations = $detection->activeIntegrations();
        if ($integrations === []) {
            $lines[] = 'None';
        }
        foreach ($integrations as $key) {
            $lines[] = DetectedIntegration::name($key) . ' - ' . $this->integrationStatus($key);
        }

        $lines[] = '';
        $lines[] = '--- Upgrade Scenario ---';
        $lines[] = strtoupper($scenario);
        $lines[] = '';
        $lines[] = '--- Active Plugins ---';

        foreach ((array) get_option('active_plugins', []) as $plugin) {
            $lines[] = (string) $plugin;
        }

        return implode("\n", $lines) . "\n";
    }

    public function buildWooCommerceStatus(): string
    {
        $request = new \WP_REST_Request('GET', '/wc/v3/system_status');
        $response = rest_do_request($request);

        $lines = [
            '=== WooCommerce System Status ===',
            'Generated: ' . gmdate('Y-m-d H:i:s') . ' UTC',
            '',
        ];

        if ($response->is_error()) {
            $lines[] = 'Status: Unable to retrieve.';
            return implode("\n", $lines);
        }

        $rawData = rest_get_server()->response_to_data($response, false);
        $sections = is_array($rawData) ? $rawData : [];

        foreach ($sections as $sectionKey => $fields) {
            $lines[] = '### ' . (string) $sectionKey;
            if (is_array($fields)) {
                foreach ($fields as $fieldKey => $value) {
                    $encoded = is_scalar($value) ? (string) $value : (string) wp_json_encode($value);
                    $lines[] = (string) $fieldKey . ': ' . $encoded;
                }
            }
            $lines[] = '';
        }

        return implode("\n", $lines);
    }

    private function integrationStatus(string $key): string
    {
        if ($key === DetectedIntegration::OUTDATED_PCP) {
            return 'Installed (outdated)';
        }
        return 'Active';
    }
}
