<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support;

class ContactController
{
    private SnapshotBuilder $builder;

    public function __construct(SnapshotBuilder $builder)
    {
        $this->builder = $builder;
    }

    public function handle(): void
    {
        check_admin_referer('paypal_ppcp_contact_support');

        if (!current_user_can('manage_options')) {
            wp_die(
                esc_html__(
                    'You do not have permission to perform this action.',
                    'paypal-payments-upgrade-readiness-tool'
                ),
                '',
                ['exit' => true]
            );
        }

        $formId = sanitize_key(
            wp_unslash(isset($_POST['ppcp_form_id']) ? (string) $_POST['ppcp_form_id'] : '')
        );

        $consent = sanitize_text_field(
            wp_unslash(isset($_POST['ppcp_consent']) ? (string) $_POST['ppcp_consent'] : '')
        );
        if ($consent !== '1') {
            wp_safe_redirect(admin_url('tools.php?page=paypal-ppcp-upgrade-readiness'));
            exit;
        }

        $replyTo = sanitize_email(
            wp_unslash(isset($_POST['ppcp_reply_email']) ? (string) $_POST['ppcp_reply_email'] : '')
        );
        if ($replyTo === '') {
            $replyTo = (string) get_option('admin_email', '');
        }

        $sent = $this->sendEmail($replyTo);
        $userId = get_current_user_id();
        if ($sent) {
            set_transient('ppcp_support_result_' . $userId, 'contact_sent', 5 * DAY_IN_SECONDS);
            wp_safe_redirect(admin_url('tools.php?page=paypal-ppcp-upgrade-readiness'));
            exit;
        }

        set_transient('ppcp_support_result_' . $userId . '_' . $formId, 'contact_failed', 60);
        wp_safe_redirect(admin_url('tools.php?page=paypal-ppcp-upgrade-readiness'));
        exit;
    }

    private function sendEmail(string $replyTo): bool
    {
        $snapshotFile = $this->writeTempFile('ppcp-snapshot.txt', $this->builder->build());
        $wcStatus = $this->builder->buildWooCommerceStatus();
        $statusFile = $this->writeTempFile('wc-status.txt', $wcStatus);

        $attachments = array_values(array_filter([$snapshotFile, $statusFile]));

        $subject = sprintf(
            'PayPal Payments Upgrade Readiness — Support Request from %s',
            get_bloginfo('url')
        );
        $body = sprintf(
            "A merchant has requested support.\n\nSite: %s\nReply-To: %s\n\n"
                . 'See attached files for environment snapshot and WooCommerce system status.',
            get_bloginfo('url'),
            $replyTo
        );
        $headers = $replyTo !== '' ? ['Reply-To: ' . $replyTo] : [];

        $sent = wp_mail(
            SupportConfig::recipientEmail(),
            $subject,
            $body,
            $headers,
            $attachments
        );

        foreach ($attachments as $file) {
            if (is_file($file)) {
                wp_delete_file($file);
            }
        }

        return $sent;
    }

    private function writeTempFile(string $filename, string $content): string
    {
        $dir = get_temp_dir();
        $file = $dir . wp_unique_filename($dir, $filename);
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
        if (file_put_contents($file, $content) === false) {
            return '';
        }
        return $file;
    }
}
