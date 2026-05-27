<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Scenario;

class CtaSection
{
    private EnvironmentSection $envSection;
    private string $supportResult = '';

    public function __construct(EnvironmentSection $envSection)
    {
        $this->envSection = $envSection;
    }

    public function render(string $scenario): void
    {
        $supportKey = 'ppcp_support_result_' . get_current_user_id();
        $this->supportResult = (string) get_transient($supportKey);

        // contact_failed is a one-time flash; contact_sent persists for 5 days.
        if ($this->supportResult === 'contact_failed') {
            delete_transient($supportKey);
        }

        $actionKey = 'ppcp_upgrade_result_' . get_current_user_id();
        $action = (string) get_transient($actionKey);
        if ($action !== '') {
            delete_transient($actionKey);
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
        <div class="notice notice-success inline ppcp-notice">
            <p><?= esc_html($text) ?></p>
            <div class="ppcp-actions">
                <form method="post" action="<?= esc_url($actionUrl) ?>">
                    <?php wp_nonce_field('paypal_ppcp_install') ?>
                    <input type="hidden" name="action" value="paypal_ppcp_install">
                    <button type="submit" class="button button-primary">
                        <?= esc_html($installLabel) ?>
                    </button>
                </form>
                <?php $this->renderSupportForm(); ?>
            </div>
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
        <div class="notice notice-warning inline ppcp-notice">
            <p><?= esc_html($text) ?></p>
            <div class="ppcp-actions">
                <form method="post" action="<?= esc_url($actionUrl) ?>">
                    <?php wp_nonce_field('paypal_ppcp_update') ?>
                    <input type="hidden" name="action" value="paypal_ppcp_update">
                    <button type="submit" class="button button-primary">
                        <?= esc_html($updateLabel) ?>
                    </button>
                </form>
                <?php $this->renderSupportForm(); ?>
            </div>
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
        <div class="notice notice-success inline ppcp-notice">
            <p><?= esc_html($text) ?></p>
            <p><?= esc_html($supportText) ?></p>
            <?php $this->renderSupportForm(); ?>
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
        <div class="notice notice-warning inline ppcp-notice">
            <p><?= esc_html($text) ?></p>
            <?php $this->renderSupportForm(); ?>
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
        <div class="notice notice-success inline ppcp-notice">
            <p><?= esc_html($text) ?></p>
            <p>
                <?= esc_html($nextStepText) ?>
                — <a href="<?= esc_url($onboardUrl) ?>"
                    class="button button-primary"><?= esc_html($onboardLabel) ?></a>
            </p>
            <?php $this->renderSupportForm(); ?>
        </div>
        <?php
    }

    private function renderErrorNotice(string $text): void
    {
        ?>
        <div class="notice notice-error inline ppcp-notice">
            <p><?= esc_html($text) ?></p>
            <?php $this->renderSupportForm(); ?>
        </div>
        <?php
    }

    private function renderSupportSent(): void
    {
        $btnLabel = __('Contact Support', 'paypal-payments-upgrade-readiness-tool');
        $sentText = __(
            'We\'ve received your request and are processing it. Check your email for next steps.',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <button type="button" class="button" disabled>
            <?= esc_html($btnLabel) ?>
        </button>
        <p class="ppcp-support__sent"><?= esc_html($sentText) ?></p>
        <?php
    }

    private function renderSupportForm(): void
    {
        if ($this->supportResult === 'contact_sent') {
            $this->renderSupportSent();
            return;
        }

        $btnLabel = __('Contact Support', 'paypal-payments-upgrade-readiness-tool');
        $emailLabel = __(
            'Your email (we\'ll reply here):',
            'paypal-payments-upgrade-readiness-tool'
        );
        $sendLabel = __('Send', 'paypal-payments-upgrade-readiness-tool');
        $adminEmail = (string) get_option('admin_email', '');
        $actionUrl = admin_url('admin-post.php');
        $failed = $this->supportResult === 'contact_failed';
        $errorText = __(
            'Failed to send your request. Please try again.',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <details class="ppcp-support"<?= esc_attr($failed ? ' open' : '') ?>>
            <summary class="button">
                <?= esc_html($btnLabel) ?>
            </summary>
            <div class="ppcp-support__panel">
                <?php if ($failed) : ?>
                    <p class="ppcp-support__error"><?= esc_html($errorText) ?></p>
                <?php endif; ?>
                <form method="post" action="<?= esc_url($actionUrl) ?>">
                    <?php wp_nonce_field('paypal_ppcp_contact_support') ?>
                    <input type="hidden" name="action" value="paypal_ppcp_contact_support">
                    <p class="ppcp-support__field">
                        <label>
                            <?= esc_html($emailLabel) ?><br>
                            <input type="email"
                                    name="ppcp_reply_email"
                                    value="<?= esc_attr($adminEmail) ?>"
                                    class="ppcp-support__email">
                        </label>
                    </p>
                    <button type="submit" class="button button-primary">
                        <?= esc_html($sendLabel) ?>
                    </button>
                </form>
            </div>
        </details>
        <?php
    }
}
