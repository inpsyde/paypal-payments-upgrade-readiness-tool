<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support;

class SupportFormRenderer
{
    private string $formId;
    private ?string $result = null;

    public function __construct(string $formId)
    {
        $this->formId = $formId;
    }

    public function hasSent(): bool
    {
        return $this->result() === 'contact_sent';
    }

    public function render(): void
    {
        if ($this->result() === 'contact_sent') {
            $this->renderSent();
            return;
        }

        $failed = $this->result() === 'contact_failed';
        $actionUrl = admin_url('admin-post.php');
        $adminEmail = (string) get_option('admin_email', '');
        $triggerText = __('contact support', 'paypal-payments-upgrade-readiness-tool');
        $labelText = __(
            'Where should we send the reply?',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <details class="ppcp-support"<?= $failed ? ' open' : '' ?>>
            <summary class="ppcp-support__trigger"><?= esc_html($triggerText) ?></summary>
            <div class="ppcp-support__panel">
                <?php if ($failed) : ?>
                    <?php $this->renderError(); ?>
                <?php endif; ?>
                <form method="post" action="<?= esc_url($actionUrl) ?>">
                    <?php wp_nonce_field('paypal_ppcp_contact_support') ?>
                    <input type="hidden" name="action" value="paypal_ppcp_contact_support">
                    <input type="hidden" name="ppcp_form_id" value="<?= esc_attr($this->formId) ?>">
                    <label class="ppcp-support__label">
                        <?= esc_html($labelText) ?>
                    </label>
                    <?php $this->renderFormFields($adminEmail); ?>
                </form>
            </div>
        </details>
        <?php
    }

    private function result(): string
    {
        if ($this->result !== null) {
            return $this->result;
        }

        $userId = get_current_user_id();
        $sharedKey = 'ppcp_support_result_' . $userId;
        $perFormKey = $sharedKey . '_' . $this->formId;

        if (get_transient($sharedKey) === 'contact_sent') {
            $this->result = 'contact_sent';
            return $this->result;
        }

        $this->result = (string) get_transient($perFormKey);
        if ($this->result === 'contact_failed') {
            delete_transient($perFormKey);
        }

        return $this->result;
    }

    private function renderFormFields(string $adminEmail): void
    {
        $sendLabel = __('Send', 'paypal-payments-upgrade-readiness-tool');
        $consentLabel = __(
            'I agree to sharing my system status report with support.',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <label class="ppcp-support__consent">
            <input type="checkbox" name="ppcp_consent" value="1" required>
            <?= esc_html($consentLabel) ?>
        </label>
        <div class="ppcp-support__fields">
            <input
                type="email"
                name="ppcp_reply_email"
                value="<?= esc_attr($adminEmail) ?>"
                class="ppcp-support__email"
            >
            <button type="submit" class="ppcp-btn ppcp-btn--outline">
                <?= esc_html($sendLabel) ?>
            </button>
        </div>
        <?php
    }

    private function renderError(): void
    {
        $errorText = __(
            'Failed to send your request. Contact support directly at',
            'paypal-payments-upgrade-readiness-tool'
        );
        $supportEmail = SupportConfig::recipientEmail();
        ?>
        <p class="ppcp-support__error">
            <?= esc_html($errorText) ?>
            <a href="mailto:<?= esc_attr($supportEmail) ?>"><?= esc_html($supportEmail) ?></a>
        </p>
        <?php
    }

    private function renderSent(): void
    {
        $text = __(
            "We've received your request and are processing it. Check your email for next steps.",
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <p class="ppcp-support__sent"><?= esc_html($text) ?></p>
        <?php
    }
}