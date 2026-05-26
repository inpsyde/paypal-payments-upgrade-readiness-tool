<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Installer;

class InstallController
{
    private PluginInstaller $installer;

    public function __construct(PluginInstaller $installer)
    {
        $this->installer = $installer;
    }

    public function handleInstall(): void
    {
        check_admin_referer('paypal_ppcp_install');

        if (!current_user_can('install_plugins')) {
            wp_die(
                esc_html__(
                    'You do not have permission to install plugins.',
                    'paypal-payments-upgrade-readiness-tool'
                ),
                '',
                ['exit' => true]
            );
        }

        $action = $this->installer->install() ? 'installed' : 'install_failed';
        set_transient('ppcp_upgrade_result_' . get_current_user_id(), $action, 60);

        wp_safe_redirect(admin_url('tools.php?page=paypal-ppcp-upgrade-readiness'));
        exit;
    }

    public function handleUpdate(): void
    {
        check_admin_referer('paypal_ppcp_update');

        if (!current_user_can('update_plugins')) {
            wp_die(
                esc_html__(
                    'You do not have permission to update plugins.',
                    'paypal-payments-upgrade-readiness-tool'
                ),
                '',
                ['exit' => true]
            );
        }

        $action = $this->installer->update() ? 'updated' : 'update_failed';
        set_transient('ppcp_upgrade_result_' . get_current_user_id(), $action, 60);

        wp_safe_redirect(admin_url('tools.php?page=paypal-ppcp-upgrade-readiness'));
        exit;
    }
}
