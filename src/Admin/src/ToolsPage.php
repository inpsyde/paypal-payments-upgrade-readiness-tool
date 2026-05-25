<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityChecker;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityResult;

class ToolsPage
{
    private CompatibilityChecker $checker;

    public function __construct(CompatibilityChecker $checker)
    {
        $this->checker = $checker;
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
        $results = $this->checker->check();
        $heading = __(
            'PayPal Payments Upgrade Readiness Tool',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="wrap">
            <h1><?= esc_html($heading) ?></h1>
            <?php $this->renderStatusNotice($results); ?>
            <?php $this->renderTable($results); ?>
        </div>
        <?php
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
        <table class="wp-list-table widefat fixed striped" style="max-width:640px;margin-top:20px">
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
