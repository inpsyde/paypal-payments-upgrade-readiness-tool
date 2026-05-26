<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityChecker;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityResult;

class EnvironmentSection
{
    private CompatibilityChecker $checker;
    /** @var list<CompatibilityResult>|null */
    private ?array $cachedResults = null;

    public function __construct(CompatibilityChecker $checker)
    {
        $this->checker = $checker;
    }

    public function hasBlockers(): bool
    {
        foreach ($this->results() as $result) {
            if (!$result->passes()) {
                return true;
            }
        }

        return false;
    }

    public function render(): void
    {
        $heading = __(
            'Environment Requirements',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <h2><?= esc_html($heading) ?></h2>
        <?php $this->renderNotices(); ?>
        <?php $this->renderTable(); ?>
        <?php
    }

    private function renderNotices(): void
    {
        if (!$this->hasBlockers()) {
            $text = __(
                'All environment requirements are met.',
                'paypal-payments-upgrade-readiness-tool'
            );
            ?>
            <div class="notice notice-success inline"><p><?= esc_html($text) ?></p></div>
            <?php
            return;
        }

        foreach ($this->results() as $result) {
            if ($result->passes()) {
                continue;
            }
            $this->renderBlockerNotice($result);
        }
    }

    private function renderBlockerNotice(CompatibilityResult $result): void
    {
        $message = $this->blockerMessage($result);
        // TODO: replace with official per-component documentation URLs before release.
        $docUrl = '#';
        $learnMore = __('Learn more', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="notice notice-error inline" style="margin-top:10px">
            <p>
                <?= esc_html($message) ?>
                — <a href="<?= esc_url($docUrl) ?>"
                    target="_blank"
                    rel="noopener noreferrer"><?= esc_html($learnMore) ?></a>
            </p>
        </div>
        <?php
    }

    private function blockerMessage(CompatibilityResult $result): string
    {
        $detected = $result->detected();
        $required = $result->required();

        if ($result->component() === 'PHP') {
            // translators: %1$s = detected PHP version, %2$s = required PHP version.
            $format = __(
                'Please upgrade PHP to %2$s or higher (you have %1$s).',
                'paypal-payments-upgrade-readiness-tool'
            );
            return sprintf($format, $detected, $required);
        }

        if ($result->component() === 'WordPress') {
            // translators: %1$s = detected WP version, %2$s = required WP version.
            $format = __(
                'Please upgrade WordPress to %2$s or higher (you have %1$s).',
                'paypal-payments-upgrade-readiness-tool'
            );
            return sprintf($format, $detected, $required);
        }

        if ($result->component() === 'WooCommerce') {
            // translators: %1$s = detected WooCommerce version, %2$s = required version.
            $format = __(
                'Please update WooCommerce to %2$s or higher (you have %1$s).',
                'paypal-payments-upgrade-readiness-tool'
            );
            return sprintf($format, $detected, $required);
        }

        // translators: %1$s = component name, %2$s = required version.
        $format = __(
            '%1$s does not meet the minimum requirement (%2$s).',
            'paypal-payments-upgrade-readiness-tool'
        );
        return sprintf($format, $result->component(), $required);
    }

    private function renderTable(): void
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
                <?php foreach ($this->results() as $result) : ?>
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

    /** @return list<CompatibilityResult> */
    private function results(): array
    {
        if ($this->cachedResults === null) {
            $this->cachedResults = $this->checker->check();
        }

        return $this->cachedResults;
    }
}
