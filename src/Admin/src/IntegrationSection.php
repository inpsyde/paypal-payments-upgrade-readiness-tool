<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\LegacyIntegrationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Scenario;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\ScenarioResolver;

class IntegrationSection
{
    private LegacyIntegrationDetector $detector;
    private ScenarioResolver $resolver;
    private EnvironmentSection $envSection;

    public function __construct(
        LegacyIntegrationDetector $detector,
        ScenarioResolver $resolver,
        EnvironmentSection $envSection
    ) {

        $this->detector = $detector;
        $this->resolver = $resolver;
        $this->envSection = $envSection;
    }

    public function render(): void
    {
        $detection = $this->detector->detect();
        $scenario = $this->resolver->resolve($detection);
        $heading = __(
            'Detected PayPal Integrations',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <h2 style="margin-top:30px"><?= esc_html($heading) ?></h2>
        <?php $this->renderIntegrationTable($detection->activeIntegrations()); ?>
        <?php $this->renderScenarioCta($scenario); ?>
        <?php
    }

    /** @param list<string> $integrations */
    private function renderIntegrationTable(array $integrations): void
    {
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

    private function renderScenarioCta(string $scenario): void
    {
        if ($this->envSection->hasBlockers()) {
            $text = __(
                'Resolve the environment issues above before upgrading.',
                'paypal-payments-upgrade-readiness-tool'
            );
            $supportLabel = __('Contact Support', 'paypal-payments-upgrade-readiness-tool');
            // TODO: replace with the official support URL before release.
            $supportUrl = '#';
            ?>
            <div class="notice notice-warning inline" style="margin-top:20px">
                <p>
                    <?= esc_html($text) ?>
                    — <a href="<?= esc_url($supportUrl) ?>"
                        target="_blank"
                        rel="noopener noreferrer"><?= esc_html($supportLabel) ?></a>
                </p>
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
}
