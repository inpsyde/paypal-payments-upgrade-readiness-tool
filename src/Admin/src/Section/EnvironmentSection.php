<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support\SupportFormRenderer;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityChecker;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityResult;

class EnvironmentSection
{
    private CompatibilityChecker $checker;
    private SupportFormRenderer $supportForm;
    /** @var list<CompatibilityResult>|null */
    private ?array $cachedResults = null;

    public function __construct(CompatibilityChecker $checker, SupportFormRenderer $supportForm)
    {
        $this->checker = $checker;
        $this->supportForm = $supportForm;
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

    public function render(bool $collapsed = false): void
    {
        $badgeClass = $this->hasBlockers()
            ? 'ppcp-step-badge ppcp-step-badge--red'
            : 'ppcp-step-badge ppcp-step-badge--green';
        $heading = __('Site technical requirements', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <details class="ppcp-card" <?= $collapsed ? '' : 'open' ?>>
            <summary class="ppcp-card__header">
                <span class="<?= esc_attr($badgeClass) ?>" aria-hidden="true">1</span>
                <span class="ppcp-card__title"><?= esc_html($heading) ?></span>
            </summary>
            <div class="ppcp-card__rows">
                <?php foreach ($this->results() as $result) : ?>
                    <?php $this->renderRow($result); ?>
                <?php endforeach; ?>
            </div>
            <?php $this->renderFooter(); ?>
        </details>
        <?php
    }

    private function renderRow(CompatibilityResult $result): void
    {
        $rowClass = $result->passes() ? 'ppcp-card__row' : 'ppcp-card__row ppcp-card__row--blocker';
        ?>
        <div class="<?= esc_attr($rowClass) ?>">
            <div class="ppcp-card__row-left">
                <?php $this->renderRowIcon($result->passes()); ?>
                <div class="ppcp-row-text">
                    <span class="ppcp-row-label"><?= esc_html($result->component()) ?> <?= esc_html(__('version', 'paypal-payments-upgrade-readiness-tool')) ?></span>
                    <span class="ppcp-row-desc"><?= esc_html($this->rowDescription($result)) ?></span>
                </div>
            </div>
            <div class="ppcp-card__row-right">
                <?php $this->renderStatusPill($result->passes()); ?>
            </div>
        </div>
        <?php
        if (!$result->passes()) {
            $this->renderBlockerExpansion($result);
        }
    }

    private function renderRowIcon(bool $passes): void
    {
        $cls = $passes ? 'ppcp-row-icon ppcp-row-icon--pass' : 'ppcp-row-icon ppcp-row-icon--fail';
        $srText = $passes
            ? __('Pass', 'paypal-payments-upgrade-readiness-tool')
            : __('Fail', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <span class="<?= esc_attr($cls) ?>" aria-hidden="true"></span>
        <span class="screen-reader-text"><?= esc_html($srText) ?></span>
        <?php
    }

    private function renderStatusPill(bool $passes): void
    {
        $pillClass = $passes
            ? 'ppcp-status-pill ppcp-status-pill--ok'
            : 'ppcp-status-pill ppcp-status-pill--error';
        $dotClass = $passes
            ? 'ppcp-status-dot ppcp-status-dot--ok'
            : 'ppcp-status-dot ppcp-status-dot--error';
        $label = $passes
            ? __('Ok', 'paypal-payments-upgrade-readiness-tool')
            : __('Needs update', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <span class="<?= esc_attr($pillClass) ?>">
            <span class="<?= esc_attr($dotClass) ?>" aria-hidden="true"></span>
            <span><?= esc_html($label) ?></span>
        </span>
        <?php
    }

    private function renderBlockerExpansion(CompatibilityResult $result): void
    {
        $title = $this->blockerTitle($result);
        $desc = $this->blockerDescription($result);
        $updateUrl = $this->updateUrl($result);
        $updateLabel = $this->updateLabel($result);
        ?>
        <div class="ppcp-card__blocker-body">
            <div class="ppcp-card__blocker-text">
                <span class="ppcp-card__blocker-title"><?= esc_html($title) ?></span>
                <span class="ppcp-card__blocker-desc"><?= esc_html($desc) ?></span>
            </div>
            <?php if ($updateUrl !== '') : ?>
                <a href="<?= esc_url($updateUrl) ?>" class="ppcp-btn ppcp-btn--danger">
                    <?= esc_html($updateLabel) ?>
                </a>
            <?php endif; ?>
        </div>
        <?php
    }

    private function renderFooter(): void
    {
        $docUrl = 'https://woocommerce.com/document/woocommerce-paypal-payments/upgrade-readiness-tool/';
        $docLabel = __('Read the documentation', 'paypal-payments-upgrade-readiness-tool');
        $preText = __(
            'Not sure what one of these means?',
            'paypal-payments-upgrade-readiness-tool'
        );
        $orText = __('or', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="ppcp-card__footer">
            <span>
                <?= esc_html($preText) ?>
                <a href="<?= esc_url($docUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= esc_html($docLabel) ?>
                </a>
                <?= esc_html($orText) ?>
            </span>
            <?php $this->supportForm->render(); ?>
        </div>
        <?php
    }

    private function rowDescription(CompatibilityResult $result): string
    {
        if ($result->passes()) {
            return sprintf(
                // translators: %1$s = component name, %2$s = detected version.
                __(
                    'Your %1$s (%2$s) is up to date and fully compatible',
                    'paypal-payments-upgrade-readiness-tool'
                ),
                $result->component(),
                $result->detected()
            );
        }

        return sprintf(
            // translators: %1$s = component name, %2$s = detected version.
            __(
                'Your version (%1$s) needs updating to %2$s or higher',
                'paypal-payments-upgrade-readiness-tool'
            ),
            $result->detected(),
            $result->required()
        );
    }

    private function blockerTitle(CompatibilityResult $result): string
    {
        return sprintf(
            // translators: %s = component name.
            __('%s is out of date', 'paypal-payments-upgrade-readiness-tool'),
            $result->component()
        );
    }

    private function blockerDescription(CompatibilityResult $result): string
    {
        if ($result->component() === 'WooCommerce') {
            return __(
                "Updating takes about 1 minute and won't affect your store, products, or orders. Your data is safe.",
                'paypal-payments-upgrade-readiness-tool'
            );
        }

        if ($result->component() === 'WordPress') {
            return __(
                "Updating WordPress takes a few minutes and won't affect your content or orders.",
                'paypal-payments-upgrade-readiness-tool'
            );
        }

        return sprintf(
            // translators: %1$s = component name, %2$s = required version.
            __('%1$s must be %2$s or higher. Contact your hosting provider to upgrade.', 'paypal-payments-upgrade-readiness-tool'),
            $result->component(),
            $result->required()
        );
    }

    private function updateUrl(CompatibilityResult $result): string
    {
        if ($result->component() === 'WooCommerce') {
            return admin_url('plugins.php?plugin_status=upgrade');
        }

        if ($result->component() === 'WordPress') {
            return admin_url('update-core.php');
        }

        return '';
    }

    private function updateLabel(CompatibilityResult $result): string
    {
        return sprintf(
            // translators: %s = component name.
            __('Update %s now', 'paypal-payments-upgrade-readiness-tool'),
            $result->component()
        );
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