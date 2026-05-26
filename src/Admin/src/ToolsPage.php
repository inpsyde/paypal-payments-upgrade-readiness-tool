<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin;

class ToolsPage
{
    private EnvironmentSection $envSection;
    private IntegrationSection $integrationSection;

    public function __construct(
        EnvironmentSection $envSection,
        IntegrationSection $integrationSection
    ) {

        $this->envSection = $envSection;
        $this->integrationSection = $integrationSection;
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
        $heading = __(
            'PayPal Payments Upgrade Readiness Tool',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="wrap">
            <h1><?= esc_html($heading) ?></h1>
            <?php $this->envSection->render(); ?>
            <?php $this->integrationSection->render(); ?>
        </div>
        <?php
    }
}
