<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Scenario;

class CtaSection
{
    private EnvironmentSection $envSection;

    public function __construct(EnvironmentSection $envSection)
    {
        $this->envSection = $envSection;
    }

    public function render(string $scenario): void
    {
        $transientKey = 'ppcp_upgrade_result_' . get_current_user_id();
        $action = (string) get_transient($transientKey);
        if ($action !== '') {
            delete_transient($transientKey);
        }

        if (in_array($action, ['installed', 'updated', 'install_failed', 'update_failed'], true)) {
            $this->renderActionResult($action);
            return;
        }

        if ($this->envSection->hasBlockers()) {
            $this->renderEnvBlocker();
            return;
        }

        if ($scenario === Scenario::ONBOARDED) {
            $this->renderOnboarded();
            return;
        }

        if ($scenario === Scenario::NEEDS_ONBOARDING) {
            $this->renderReady();
            return;
        }

        if ($scenario === Scenario::UPDATE) {
            $this->renderUpdate();
            return;
        }

        $this->renderInstall();
    }

    private function renderActionResult(string $action): void
    {
        if ($action === 'installed') {
            $this->renderInstallSuccess();
            return;
        }

        if ($action === 'updated') {
            $this->renderUpdateSuccess();
            return;
        }

        if ($action === 'install_failed') {
            $this->renderInstallError();
            return;
        }

        $this->renderUpdateError();
    }

    private function renderInstall(): void
    {
        $text = __(
            'Your environment is ready. Install WooCommerce PayPal Payments to get started.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $installLabel = __(
            'Install WooCommerce PayPal Payments',
            'paypal-payments-upgrade-readiness-tool'
        );
        $actionUrl = admin_url('admin-post.php');
        ?>
        <div class="notice notice-success inline" style="margin-top:20px">
            <p><?= esc_html($text) ?></p>
            <form method="post" action="<?= esc_url($actionUrl) ?>">
                <?php wp_nonce_field('paypal_ppcp_install') ?>
                <input type="hidden" name="action" value="paypal_ppcp_install">
                <button type="submit" class="button button-primary">
                    <?= esc_html($installLabel) ?>
                </button>
                <?= esc_html(__('or', 'paypal-payments-upgrade-readiness-tool')) ?>
                <?php $this->renderSupportButton(); ?>
            </form>
        </div>
        <?php
    }

    private function renderUpdate(): void
    {
        $text = __(
            'WooCommerce PayPal Payments is installed but needs updating.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $updateLabel = __('Update Now', 'paypal-payments-upgrade-readiness-tool');
        $actionUrl = admin_url('admin-post.php');
        ?>
        <div class="notice notice-warning inline" style="margin-top:20px">
            <p><?= esc_html($text) ?></p>
            <form method="post" action="<?= esc_url($actionUrl) ?>">
                <?php wp_nonce_field('paypal_ppcp_update') ?>
                <input type="hidden" name="action" value="paypal_ppcp_update">
                <button type="submit" class="button button-primary">
                    <?= esc_html($updateLabel) ?>
                </button>
                <?= esc_html(__('or', 'paypal-payments-upgrade-readiness-tool')) ?>
                <?php $this->renderSupportButton(); ?>
            </form>
        </div>
        <?php
    }

    private function renderInstallSuccess(): void
    {
        $successText = __(
            'WooCommerce PayPal Payments has been installed and activated successfully.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $this->renderSuccessWithOnboarding($successText);
    }

    private function renderUpdateSuccess(): void
    {
        $successText = __(
            'WooCommerce PayPal Payments has been updated successfully.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $this->renderSuccessWithOnboarding($successText);
    }

    private function renderOnboarded(): void
    {
        $text = __(
            'WooCommerce PayPal Payments is installed and your PayPal account is connected.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $supportText = __(
            'If you experience any issues, feel free to reach out.',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="notice notice-success inline" style="margin-top:20px">
            <p><?= esc_html($text) ?></p>
            <p>
                <?= esc_html($supportText) ?>
                — <?php $this->renderSupportButton(); ?>
            </p>
        </div>
        <?php
    }

    private function renderReady(): void
    {
        $text = __(
            'WooCommerce PayPal Payments is installed.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $this->renderSuccessWithOnboarding($text);
    }

    private function renderInstallError(): void
    {
        $text = __(
            'Installation failed. Please try again or contact support.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $this->renderErrorNotice($text);
    }

    private function renderUpdateError(): void
    {
        $text = __(
            'Update failed. Please try again or contact support.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $this->renderErrorNotice($text);
    }

    private function renderEnvBlocker(): void
    {
        $text = __(
            'Resolve the environment issues above before upgrading.',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="notice notice-warning inline" style="margin-top:20px">
            <p>
                <?= esc_html($text) ?>
                — <?php $this->renderSupportButton(); ?>
            </p>
        </div>
        <?php
    }

    private function renderSuccessWithOnboarding(string $text): void
    {
        $nextStepText = __(
            'As a next step, connect your PayPal account to start accepting payments.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $onboardLabel = __('Connect PayPal Account', 'paypal-payments-upgrade-readiness-tool');
        $onboardUrl = admin_url('admin.php?page=wc-settings&tab=checkout&section=ppcp-gateway');
        ?>
        <div class="notice notice-success inline" style="margin-top:20px">
            <p><?= esc_html($text) ?></p>
            <p>
                <?= esc_html($nextStepText) ?>
                — <a href="<?= esc_url($onboardUrl) ?>"
                    class="button button-primary"><?= esc_html($onboardLabel) ?></a>
                <?= esc_html(__('or', 'paypal-payments-upgrade-readiness-tool')) ?>
                <?php $this->renderSupportButton(); ?>
            </p>
        </div>
        <?php
    }

    private function renderErrorNotice(string $text): void
    {
        ?>
        <div class="notice notice-error inline" style="margin-top:20px">
            <p>
                <?= esc_html($text) ?>
                — <?php $this->renderSupportButton(); ?>
            </p>
        </div>
        <?php
    }

    private function renderSupportButton(): void
    {
        $label = __('Contact Support', 'paypal-payments-upgrade-readiness-tool');
        // TODO: replace with the official support URL before release.
        $url = '#';
        ?>
        <a href="<?= esc_url($url) ?>"
            class="button"
            target="_blank"
            rel="noopener noreferrer"><?= esc_html($label) ?></a>
        <?php
    }
}
