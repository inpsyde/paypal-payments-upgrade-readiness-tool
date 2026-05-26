<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectionResult;

class IntegrationSection
{
    public function render(DetectionResult $detection): void
    {
        $displayIntegrations = [];
        $hidden = [DetectedIntegration::CURRENT_PCP, DetectedIntegration::ONBOARDED_PCP];
        foreach ($detection->activeIntegrations() as $key) {
            if (!in_array($key, $hidden, true)) {
                $displayIntegrations[] = $key;
            }
        }

        $heading = __(
            'Detected PayPal Integrations',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <h2 style="margin-top:30px"><?= esc_html($heading) ?></h2>
        <?php $this->renderTable($displayIntegrations); ?>
        <?php
    }

    /** @param list<string> $integrations */
    private function renderTable(array $integrations): void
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
                    <?php $this->renderRow($key); ?>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }

    private function renderRow(string $key): void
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

    private function integrationStatus(string $key): string
    {
        if ($key === DetectedIntegration::OUTDATED_PCP) {
            return __('Installed (outdated)', 'paypal-payments-upgrade-readiness-tool');
        }

        return __('Active', 'paypal-payments-upgrade-readiness-tool');
    }
}
