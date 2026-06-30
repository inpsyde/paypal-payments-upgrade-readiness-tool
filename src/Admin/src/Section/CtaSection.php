<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support\SupportFormRenderer;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Scenario;

class CtaSection
{
    private SupportFormRenderer $supportForm;

    public function __construct(SupportFormRenderer $supportForm)
    {
        $this->supportForm = $supportForm;
    }

    public function render(string $scenario, string $action, bool $hasBlockers): void
    {
        if (in_array($action, ['installed', 'updated', 'install_failed', 'update_failed'], true)) {
            $this->renderActionResult($action);
            return;
        }

        if ($hasBlockers) {
            $this->renderLocked();
            return;
        }

        if ($scenario === Scenario::NEEDS_ONBOARDING) {
            $this->renderNeedsOnboarding();
            return;
        }

        if ($scenario === Scenario::UPDATE) {
            $this->renderUpdate();
            return;
        }

        $this->renderInstall();
    }

    /**
     * @param list<string> $collisions
     */
    public function renderCollision(array $collisions): void
    {
        $count = count($collisions);
        $heading = $count === 1
            ? __('Incompatible plugin detected', 'paypal-payments-upgrade-readiness-tool')
            : __('Incompatible plugins detected', 'paypal-payments-upgrade-readiness-tool');
        $body = __(
            'One or more active plugins are known to conflict with WooCommerce PayPal Payments. Contact support before proceeding to ensure a smooth and safe installation.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $footerPre = __(
            'Our support team can help you resolve these conflicts.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $ariaWarning = __('Warning', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="ppcp-card ppcp-card--warning">
            <div class="ppcp-card__header">
                <span
                    class="ppcp-step-badge ppcp-step-badge--amber"
                    aria-label="<?= esc_attr($ariaWarning) ?>"
                >3</span>
                <span class="ppcp-card__title"><?= esc_html($heading) ?></span>
            </div>
            <p class="ppcp-card__body-text"><?= esc_html($body) ?></p>
            <ul class="ppcp-collision-list">
                <?php foreach ($collisions as $name) : ?>
                    <li><?= esc_html($name) ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="ppcp-card__footer">
                <span><?= esc_html($footerPre) ?> </span>
                <?php $this->supportForm->render(); ?>
            </div>
        </div>
        <?php
    }

    public function renderOnboarded(): void
    {
        $title = __(
            'All done! Your store is ready to take payments.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $body1 = __(
            "WooCommerce PayPal Payments is connected and running.",
            'paypal-payments-upgrade-readiness-tool'
        );
        $body2 = __(
            "Your customers can now check out with PayPal — safely and without interruptions.",
            'paypal-payments-upgrade-readiness-tool'
        );
        $footerPre = __('Need more help?', 'paypal-payments-upgrade-readiness-tool');
        $ariaComplete = __('Complete', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="ppcp-card ppcp-card--complete">
            <div class="ppcp-card__header">
                <span
                    class="ppcp-step-badge ppcp-step-badge--check"
                    aria-label="<?= esc_attr($ariaComplete) ?>"
                ></span>
                <span class="ppcp-card__title"><?= esc_html($title) ?></span>
            </div>
            <p class="ppcp-card__body-text"><?= esc_html($body1) ?></p>
            <p class="ppcp-card__body-text"><?= esc_html($body2) ?></p>
            <div class="ppcp-card__footer">
                <span><?= esc_html($footerPre) ?> </span>
                <?php $this->supportForm->render(); ?>
            </div>
        </div>
        <?php
    }

    private function renderActionResult(string $action): void
    {
        if ($action === 'installed' || $action === 'updated') {
            $this->renderInstallSuccess($action);
            return;
        }

        $this->renderActionError($action);
    }

    private function renderInstall(): void
    {
        $heading = __(
            'Install the WooCommerce PayPal Payments plugin',
            'paypal-payments-upgrade-readiness-tool'
        );
        $body = __(
            "Your site is ready. Installation takes about 2 minutes and won't interrupt your store.",
            'paypal-payments-upgrade-readiness-tool'
        );
        $btnLabel = __(
            'Install WooCommerce PayPal Payments',
            'paypal-payments-upgrade-readiness-tool'
        );
        $actionUrl = admin_url('admin-post.php');
        $footerPre = __(
            'Prefer to have someone walk you through it?',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="ppcp-card ppcp-card--action">
            <div class="ppcp-card__header">
                <span class="ppcp-step-badge ppcp-step-badge--blue" aria-hidden="true">3</span>
                <span class="ppcp-card__title"><?= esc_html($heading) ?></span>
            </div>
            <p class="ppcp-card__body-text"><?= esc_html($body) ?></p>
            <form method="post" action="<?= esc_url($actionUrl) ?>">
                <?php wp_nonce_field('paypal_ppcp_install') ?>
                <input type="hidden" name="action" value="paypal_ppcp_install">
                <button type="submit" class="ppcp-btn ppcp-btn--primary">
                    <?= esc_html($btnLabel) ?>
                </button>
            </form>
            <div class="ppcp-card__footer">
                <span><?= esc_html($footerPre) ?> </span>
                <?php $this->supportForm->render(); ?>
            </div>
        </div>
        <?php
    }

    private function renderUpdate(): void
    {
        $heading = __(
            'Update WooCommerce PayPal Payments',
            'paypal-payments-upgrade-readiness-tool'
        );
        $body = __(
            'WooCommerce PayPal Payments is installed but needs updating before you can reconnect.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $btnLabel = __('Update Now', 'paypal-payments-upgrade-readiness-tool');
        $actionUrl = admin_url('admin-post.php');
        $footerPre = __(
            'Prefer to have someone walk you through it?',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="ppcp-card ppcp-card--action">
            <div class="ppcp-card__header">
                <span class="ppcp-step-badge ppcp-step-badge--blue" aria-hidden="true">3</span>
                <span class="ppcp-card__title"><?= esc_html($heading) ?></span>
            </div>
            <p class="ppcp-card__body-text"><?= esc_html($body) ?></p>
            <form method="post" action="<?= esc_url($actionUrl) ?>">
                <?php wp_nonce_field('paypal_ppcp_update') ?>
                <input type="hidden" name="action" value="paypal_ppcp_update">
                <button type="submit" class="ppcp-btn ppcp-btn--primary">
                    <?= esc_html($btnLabel) ?>
                </button>
            </form>
            <div class="ppcp-card__footer">
                <span><?= esc_html($footerPre) ?> </span>
                <?php $this->supportForm->render(); ?>
            </div>
        </div>
        <?php
    }

    private function renderNeedsOnboarding(): void
    {
        $heading = __(
            'The WooCommerce PayPal Payments plugin is installed',
            'paypal-payments-upgrade-readiness-tool'
        );
        $body = __(
            "One last step. Connect your PayPal account to start accepting payments.",
            'paypal-payments-upgrade-readiness-tool'
        );
        $this->renderConnectCard($heading, $body);
    }

    private function renderInstallSuccess(string $action): void
    {
        $heading = $action === 'installed'
            ? __(
                'The WooCommerce PayPal Payments plugin is successfully installed',
                'paypal-payments-upgrade-readiness-tool'
            )
            : __(
                'WooCommerce PayPal Payments has been updated successfully',
                'paypal-payments-upgrade-readiness-tool'
            );

        $body = __(
            "Plugin installed successfully! One last step. You're almost there — just connect your PayPal account to start accepting payments.",
            'paypal-payments-upgrade-readiness-tool'
        );

        $this->renderConnectCard($heading, $body);
    }

    private function renderConnectCard(string $heading, string $body): void
    {
        $btnLabel = __('Connect your PayPal account', 'paypal-payments-upgrade-readiness-tool');
        $onboardUrl = admin_url('admin.php?page=wc-settings&tab=checkout&section=ppcp-gateway');
        $footerPre = __(
            'Prefer to have someone walk you through it?',
            'paypal-payments-upgrade-readiness-tool'
        );
        $ariaInstalled = __('Installed', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="ppcp-card ppcp-card--action">
            <div class="ppcp-card__header">
                <span
                    class="ppcp-step-badge ppcp-step-badge--check"
                    aria-label="<?= esc_attr($ariaInstalled) ?>"
                ></span>
                <span class="ppcp-card__title"><?= esc_html($heading) ?></span>
            </div>
            <p class="ppcp-card__body-text"><?= esc_html($body) ?></p>
            <a href="<?= esc_url($onboardUrl) ?>" class="ppcp-btn ppcp-btn--primary">
                <?= esc_html($btnLabel) ?>
            </a>
            <div class="ppcp-card__footer">
                <span><?= esc_html($footerPre) ?> </span>
                <?php $this->supportForm->render(); ?>
            </div>
        </div>
        <?php
    }

    private function renderLocked(): void
    {
        $heading = __(
            'Install the WooCommerce PayPal Payments plugin',
            'paypal-payments-upgrade-readiness-tool'
        );
        $body = __(
            'Complete step 1 first. Once your environment is updated, this step will unlock and you\'ll be able to install WooCommerce PayPal Payments in one click.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $btnLabel = __(
            'Install WooCommerce PayPal Payments',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="ppcp-card ppcp-card--action ppcp-card--locked" aria-disabled="true">
            <div class="ppcp-card__header">
                <span class="ppcp-step-badge ppcp-step-badge--blue" aria-hidden="true">3</span>
                <span class="ppcp-card__title"><?= esc_html($heading) ?></span>
            </div>
            <p class="ppcp-card__body-text"><?= esc_html($body) ?></p>
            <button type="button" class="ppcp-btn ppcp-btn--primary" disabled>
                <?= esc_html($btnLabel) ?>
            </button>
        </div>
        <?php
    }

    private function renderActionError(string $action): void
    {
        $text = $action === 'install_failed'
            ? __(
                'Installation failed. Please try again or contact support.',
                'paypal-payments-upgrade-readiness-tool'
            )
            : __(
                'Update failed. Please try again or contact support.',
                'paypal-payments-upgrade-readiness-tool'
            );

        $heading = $action === 'install_failed'
            ? __(
                'Install the WooCommerce PayPal Payments plugin',
                'paypal-payments-upgrade-readiness-tool'
            )
            : __(
                'Update WooCommerce PayPal Payments',
                'paypal-payments-upgrade-readiness-tool'
            );

        $footerPre = __(
            'Prefer to have someone walk you through it?',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="ppcp-card ppcp-card--action ppcp-card--error">
            <div class="ppcp-card__header">
                <span class="ppcp-step-badge ppcp-step-badge--red" aria-hidden="true">3</span>
                <span class="ppcp-card__title"><?= esc_html($heading) ?></span>
            </div>
            <p class="ppcp-card__body-text ppcp-card__body-text--error"><?= esc_html($text) ?></p>
            <div class="ppcp-card__footer">
                <span><?= esc_html($footerPre) ?> </span>
                <?php $this->supportForm->render(); ?>
            </div>
        </div>
        <?php
    }
}