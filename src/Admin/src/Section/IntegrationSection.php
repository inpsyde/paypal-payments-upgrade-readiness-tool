<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support\SupportFormRenderer;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectionResult;

class IntegrationSection
{
    private SupportFormRenderer $supportForm;

    public function __construct(SupportFormRenderer $supportForm)
    {
        $this->supportForm = $supportForm;
    }

    /**
     * @param list<string> $collisions
     * @param list<string> $recommendations
     */
    public function render(
        DetectionResult $detection,
        bool $collapsed = false,
        array $collisions = [],
        array $recommendations = []
    ): void {

        $heading = __('Your current PayPal setup', 'paypal-payments-upgrade-readiness-tool');
        $displayIntegrations = $this->displayIntegrations($detection);
        ?>
        <details class="ppcp-card" <?= $collapsed ? '' : 'open' ?>>
            <summary class="ppcp-card__header">
                <span class="ppcp-step-badge ppcp-step-badge--green" aria-hidden="true">2</span>
                <span class="ppcp-card__title"><?= esc_html($heading) ?></span>
            </summary>
            <div class="ppcp-card__rows">
                <?php $this->renderIntegrationRows($displayIntegrations); ?>
                <?php $this->renderCollisionRows($collisions); ?>
                <?php $this->renderRecommendationRows($recommendations); ?>
            </div>
            <?php $this->renderFooter(); ?>
        </details>
        <?php
    }

    /** @param list<string> $displayIntegrations */
    private function renderIntegrationRows(array $displayIntegrations): void
    {
        if ($displayIntegrations === []) {
            $this->renderNoLegacyRow();
            return;
        }
        foreach ($displayIntegrations as $key) {
            $this->renderRow($key);
        }
    }

    private function renderNoLegacyRow(): void
    {
        $label = __(
            'No legacy PayPal integrations found',
            'paypal-payments-upgrade-readiness-tool'
        );
        $desc = __(
            "We checked your site thoroughly and found no old PayPal plugins that could interfere with the upgrade. You're in a clean state — everything is ready to go.",
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="ppcp-card__row">
            <div class="ppcp-card__row-left">
                <span class="ppcp-row-icon ppcp-row-icon--pass" aria-hidden="true"></span>
                <div class="ppcp-row-text">
                    <span class="ppcp-row-label"><?= esc_html($label) ?></span>
                    <span class="ppcp-row-desc"><?= esc_html($desc) ?></span>
                </div>
            </div>
            <div class="ppcp-card__row-right">
                <span class="ppcp-status-pill ppcp-status-pill--ok">
                    <span class="ppcp-status-dot ppcp-status-dot--ok" aria-hidden="true"></span>
                    <span><?= esc_html(__('Ok', 'paypal-payments-upgrade-readiness-tool')) ?></span>
                </span>
            </div>
        </div>
        <?php
    }

    private function renderRow(string $key): void
    {
        $label = DetectedIntegration::name($key);
        $status = $this->integrationStatus($key);
        $activeLabel = __('Active', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="ppcp-card__row">
            <div class="ppcp-card__row-left">
                <span class="ppcp-row-icon ppcp-row-icon--fail" aria-hidden="true"></span>
                <div class="ppcp-row-text">
                    <span class="ppcp-row-label"><?= esc_html($label) ?></span>
                    <span class="ppcp-row-desc"><?= esc_html($status) ?></span>
                </div>
            </div>
            <div class="ppcp-card__row-right">
                <span class="ppcp-status-pill ppcp-status-pill--error">
                    <span class="ppcp-status-dot ppcp-status-dot--error" aria-hidden="true"></span>
                    <span><?= esc_html($activeLabel) ?></span>
                </span>
            </div>
        </div>
        <?php
    }

    /** @param list<string> $collisions */
    private function renderCollisionRows(array $collisions): void
    {
        foreach ($collisions as $name) {
            $this->renderCollisionRow($name);
        }
    }

    private function renderCollisionRow(string $name): void
    {
        $status = __(
            'Incompatible with WooCommerce PayPal Payments',
            'paypal-payments-upgrade-readiness-tool'
        );
        $conflictLabel = __('Conflict', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="ppcp-card__row">
            <div class="ppcp-card__row-left">
                <span class="ppcp-row-icon ppcp-row-icon--fail" aria-hidden="true"></span>
                <div class="ppcp-row-text">
                    <span class="ppcp-row-label"><?= esc_html($name) ?></span>
                    <span class="ppcp-row-desc"><?= esc_html($status) ?></span>
                </div>
            </div>
            <div class="ppcp-card__row-right">
                <span class="ppcp-status-pill ppcp-status-pill--error">
                    <span class="ppcp-status-dot ppcp-status-dot--error" aria-hidden="true"></span>
                    <span><?= esc_html($conflictLabel) ?></span>
                </span>
            </div>
        </div>
        <?php
    }

    /** @param list<string> $recommendations */
    private function renderRecommendationRows(array $recommendations): void
    {
        foreach ($recommendations as $name) {
            $this->renderRecommendationRow($name);
        }
    }

    private function renderRecommendationRow(string $name): void
    {
        $status = __(
            'Supported — we recommend contacting support if you need help migrating your subscriptions.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $reviewLabel = __('Review recommended', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="ppcp-card__row">
            <div class="ppcp-card__row-left">
                <span class="ppcp-row-icon ppcp-row-icon--warning" aria-hidden="true"></span>
                <div class="ppcp-row-text">
                    <span class="ppcp-row-label"><?= esc_html($name) ?></span>
                    <span class="ppcp-row-desc"><?= esc_html($status) ?></span>
                </div>
            </div>
            <div class="ppcp-card__row-right">
                <span class="ppcp-status-pill ppcp-status-pill--warning">
                    <span
                        class="ppcp-status-dot ppcp-status-dot--warning"
                        aria-hidden="true"
                    ></span>
                    <span><?= esc_html($reviewLabel) ?></span>
                </span>
            </div>
        </div>
        <?php
    }

    private function renderFooter(): void
    {
        $preText = __(
            "Think you have a PayPal plugin that isn't showing up here?",
            'paypal-payments-upgrade-readiness-tool'
        );
        $learnUrl = 'https://woocommerce.com/document/woocommerce-paypal-payments/upgrade-readiness-tool/';
        $learnLabel = __('Learn why', 'paypal-payments-upgrade-readiness-tool');
        $orText = __('or', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="ppcp-card__footer">
            <span>
                <?= esc_html($preText) ?>
                <a href="<?= esc_url($learnUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= esc_html($learnLabel) ?>
                </a>
                <?= esc_html($orText) ?>
            </span>
            <?php $this->supportForm->render(); ?>
        </div>
        <?php
    }

    private function integrationStatus(string $key): string
    {
        if ($key === DetectedIntegration::OUTDATED_PCP) {
            return __('Installed (outdated)', 'paypal-payments-upgrade-readiness-tool');
        }

        return __(
            'Active — will be replaced by WooCommerce PayPal Payments',
            'paypal-payments-upgrade-readiness-tool'
        );
    }

    /** @return list<string> */
    private function displayIntegrations(DetectionResult $detection): array
    {
        $hidden = [DetectedIntegration::CURRENT_PCP, DetectedIntegration::ONBOARDED_PCP];
        $result = [];
        foreach ($detection->activeIntegrations() as $key) {
            if (!in_array($key, $hidden, true)) {
                $result[] = $key;
            }
        }

        return $result;
    }
}