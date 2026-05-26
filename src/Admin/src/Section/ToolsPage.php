<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\LegacyIntegrationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\ScenarioResolver;

class ToolsPage
{
    private LegacyIntegrationDetector $detector;
    private ScenarioResolver $resolver;
    private EnvironmentSection $envSection;
    private IntegrationSection $integrationSection;
    private CtaSection $ctaSection;

    public function __construct(
        LegacyIntegrationDetector $detector,
        ScenarioResolver $resolver,
        EnvironmentSection $envSection,
        IntegrationSection $integrationSection,
        CtaSection $ctaSection
    ) {

        $this->detector = $detector;
        $this->resolver = $resolver;
        $this->envSection = $envSection;
        $this->integrationSection = $integrationSection;
        $this->ctaSection = $ctaSection;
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
        $detection = $this->detector->detect();
        $scenario = $this->resolver->resolve($detection);
        $heading = __(
            'PayPal Payments Upgrade Readiness Tool',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="wrap">
            <h1><?= esc_html($heading) ?></h1>
            <?php $this->envSection->render(); ?>
            <?php $this->integrationSection->render($detection); ?>
            <?php $this->ctaSection->render($scenario); ?>
        </div>
        <?php
    }
}
