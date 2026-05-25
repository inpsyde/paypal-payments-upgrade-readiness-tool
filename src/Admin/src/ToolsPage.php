<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityChecker;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityResult;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectionResult;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\LegacyIntegrationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Scenario;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\ScenarioResolver;

class ToolsPage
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

    public function register(): void
    {
        add_management_page(
            __(
                'PayPal Payments Upgrade Readiness',
                'paypal-payments-upgrade-readiness-tool'
            ),
            __('PayPal Upgrade Readiness', 'paypal-payments-upgrade-readiness-tool'),
            'manage_options',
            'paypal-ppcp-upgrade-readiness',
            [$this, 'render']
        );
    }

    public function render(): void
    {
        $envResults = $this->checker->check();
        $detection = $this->detector->detect();
        $scenario = $this->resolver->resolve($detection);
        $heading = __(
            'PayPal Payments Upgrade Readiness Tool',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="wrap">
            <h1><?= esc_html($heading) ?></h1>
            <?php $this->renderEnvironmentSection($envResults); ?>
            <?php
            $this->renderIntegrationSection(
                $detection,
                $scenario,
                $this->hasBlockers($envResults)
            );
            ?>
        </div>
        <?php
    }

    /**
     * @param list<CompatibilityResult> $results
     */
    private function renderEnvironmentSection(array $results): void
    {
        $heading = __(
            'Environment Requirements',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <h2><?= esc_html($heading) ?></h2>
        <?php $this->renderStatusNotice($results); ?>
        <?php $this->renderTable($results); ?>
        <?php
    }

    private function renderIntegrationSection(
        DetectionResult $detection,
        string $scenario,
        bool $hasEnvBlockers
    ): void {

        $heading = __(
            'Detected PayPal Integrations',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <h2 style="margin-top:30px"><?= esc_html($heading) ?></h2>
        <?php $this->renderIntegrationTable($detection); ?>
        <?php $this->renderScenarioCta($scenario, $hasEnvBlockers); ?>
        <?php
    }

    private function renderIntegrationTable(DetectionResult $detection): void
    {
        $integrations = $detection->activeIntegrations();
        if ($integrations === []) {
            $text = __(
                'No active legacy PayPal integrations detected.',
                'paypal-payments-upgrade-readiness-tool'
            );
            ?>
            <p><?= esc_html($text) ?></p>
            <?php
            return;
        }

        $colName = __('Integration', 'paypal-payments-upgrade-readiness-tool');
        $colStatus = __('Status', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <table class="wp-list-table widefat fixed striped"
                style="max-width:640px;margin-top:20px">
            <thead>
                <tr>
                    <th><?= esc_html($colName) ?></th>
                    <th><?= esc_html($colStatus) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($integrations as $key) : ?>
                    <?php $this->renderIntegrationRow($key); ?>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }

    private function renderIntegrationRow(string $key): void
    {
        $label = DetectedIntegration::name($key);
        $status = $this->integrationStatus($key);
        ?>
        <tr>
            <td><?= esc_html($label) ?></td>
            <td><?= esc_html($status) ?></td>
        </tr>
        <?php
    }

    private function renderScenarioCta(string $scenario, bool $hasEnvBlockers): void
    {
        if ($hasEnvBlockers) {
            $text = __(
                'Resolve the environment issues above before upgrading.',
                'paypal-payments-upgrade-readiness-tool'
            );
            ?>
            <div class="notice notice-warning inline" style="margin-top:20px">
                <p><?= esc_html($text) ?></p>
            </div>
            <?php
            return;
        }

        if ($scenario === Scenario::B) {
            $this->renderUpdateCta();
            return;
        }

        $this->renderInstallCta();
    }

    private function renderInstallCta(): void
    {
        $text = __(
            'Your environment is ready. Install WooCommerce PayPal Payments to get started.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $installLabel = __(
            'Install WooCommerce PayPal Payments',
            'paypal-payments-upgrade-readiness-tool'
        );
        $supportLabel = __('Contact Support', 'paypal-payments-upgrade-readiness-tool');
        $orText = __('or', 'paypal-payments-upgrade-readiness-tool');
        $installUrl = admin_url(
            'plugin-install.php?tab=plugin-information&plugin=woocommerce-paypal-payments'
        );
        // TODO: replace with the official support URL before release.
        $supportUrl = '#';
        ?>
        <div class="notice notice-success inline" style="margin-top:20px">
            <p>
                <?= esc_html($text) ?>
                — <a href="<?= esc_url($installUrl) ?>"><?= esc_html($installLabel) ?></a>
                <?= esc_html($orText) ?>
                <a href="<?= esc_url($supportUrl) ?>"
                    target="_blank"
                    rel="noopener noreferrer"><?= esc_html($supportLabel) ?></a>
            </p>
        </div>
        <?php
    }

    private function renderUpdateCta(): void
    {
        $text = __(
            'WooCommerce PayPal Payments is installed but needs updating.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $updateLabel = __('Update Plugins', 'paypal-payments-upgrade-readiness-tool');
        $supportLabel = __('Contact Support', 'paypal-payments-upgrade-readiness-tool');
        $orText = __('or', 'paypal-payments-upgrade-readiness-tool');
        $updateUrl = admin_url('plugins.php');
        // TODO: replace with the official support URL before release.
        $supportUrl = '#';
        ?>
        <div class="notice notice-warning inline" style="margin-top:20px">
            <p>
                <?= esc_html($text) ?>
                — <a href="<?= esc_url($updateUrl) ?>"><?= esc_html($updateLabel) ?></a>
                <?= esc_html($orText) ?>
                <a href="<?= esc_url($supportUrl) ?>"
                    target="_blank"
                    rel="noopener noreferrer"><?= esc_html($supportLabel) ?></a>
            </p>
        </div>
        <?php
    }

    private function integrationStatus(string $key): string
    {
        if ($key === DetectedIntegration::OUTDATED_PCP) {
            return __('Installed (outdated)', 'paypal-payments-upgrade-readiness-tool');
        }

        return __('Active', 'paypal-payments-upgrade-readiness-tool');
    }

    /**
     * @param list<CompatibilityResult> $results
     */
    private function renderStatusNotice(array $results): void
    {
        if ($this->hasBlockers($results)) {
            $text = __(
                'One or more requirements are not met — upgrade to PCP is blocked (Scenario C).',
                'paypal-payments-upgrade-readiness-tool'
            );
            ?>
            <div class="notice notice-error inline"><p><?= esc_html($text) ?></p></div>
            <?php
            return;
        }

        $text = __(
            'All environment requirements are met.',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="notice notice-success inline"><p><?= esc_html($text) ?></p></div>
        <?php
    }

    /**
     * @param list<CompatibilityResult> $results
     */
    private function renderTable(array $results): void
    {
        $headers = [
            __('Component', 'paypal-payments-upgrade-readiness-tool'),
            __('Detected', 'paypal-payments-upgrade-readiness-tool'),
            __('Required', 'paypal-payments-upgrade-readiness-tool'),
            __('Status', 'paypal-payments-upgrade-readiness-tool'),
        ];
        ?>
        <table class="wp-list-table widefat fixed striped"
                style="max-width:640px;margin-top:20px">
            <thead>
                <tr>
                    <?php foreach ($headers as $header) : ?>
                        <th><?= esc_html($header) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $result) : ?>
                    <?php $this->renderRow($result); ?>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }

    private function renderRow(CompatibilityResult $result): void
    {
        $color = $result->passes() ? 'green' : '#d63638';
        $statusText = $result->passes()
            ? '✓ ' . __('Pass', 'paypal-payments-upgrade-readiness-tool')
            : '⚠ ' . __('Blocker', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <tr>
            <td><?= esc_html($result->component()) ?></td>
            <td><?= esc_html($result->detected()) ?></td>
            <td><?= esc_html($result->required()) ?></td>
            <td><span style="color:<?= esc_attr($color) ?>"><?= esc_html($statusText) ?></span></td>
        </tr>
        <?php
    }

    /**
     * @param list<CompatibilityResult> $results
     */
    private function hasBlockers(array $results): bool
    {
        foreach ($results as $result) {
            if (!$result->passes()) {
                return true;
            }
        }

        return false;
    }
}
