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

    public function buildSiteHealth(): string
    {
        require_once ABSPATH . 'wp-admin/includes/class-wp-debug-data.php';

        $sections = \WP_Debug_Data::debug_data();

        $lines = [
            '=== WordPress Site Health ===',
            'Generated: ' . gmdate('Y-m-d H:i:s') . ' UTC',
            '',
        ];

        foreach ($sections as $section) {
            if (!is_array($section)) {
                continue;
            }
            foreach ($this->formatHealthSection($section) as $line) {
                $lines[] = $line;
            }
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

    /**
     * @param array<mixed> $section
     * @return list<string>
     */
    private function formatHealthSection(array $section): array
    {
        $label = isset($section['label']) && is_string($section['label'])
            ? $section['label']
            : '';
        $fields = isset($section['fields']) && is_array($section['fields'])
            ? $section['fields']
            : [];

        $lines = ['### ' . $label];
        foreach ($fields as $field) {
            if (!is_array($field)) {
                continue;
            }
            $lines[] = $this->formatHealthField($field);
        }
        $lines[] = '';
        return $lines;
    }

    /**
     * @param array<mixed> $field
     */
    private function formatHealthField(array $field): string
    {
        $label = isset($field['label']) && is_string($field['label'])
            ? $field['label']
            : '';
        $raw = array_key_exists('value', $field) ? $field['value'] : '';
        if (array_key_exists('debug', $field)) {
            $raw = $field['debug'];
        }
        if (is_array($raw)) {
            return $label . ': ' . implode(', ', array_map('strval', $raw));
        }
        return $label . ': ' . (string) $raw;
    }
}
