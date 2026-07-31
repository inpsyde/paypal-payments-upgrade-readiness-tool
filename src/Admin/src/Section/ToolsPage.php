<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Collision\CollisionDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectionResult;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Pcp\OnboardedPcpDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\LegacyIntegrationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Recommendation\RecommendationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Scenario;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\ScenarioResolver;

class ToolsPage
{
    private LegacyIntegrationDetector $detector;
    private ScenarioResolver $resolver;
    private CollisionDetector $collisionDetector;
    private RecommendationDetector $recommendationDetector;
    private EnvironmentSection $envSection;
    private IntegrationSection $integrationSection;
    private CtaSection $ctaSection;

    public function __construct(
        LegacyIntegrationDetector $detector,
        ScenarioResolver $resolver,
        CollisionDetector $collisionDetector,
        RecommendationDetector $recommendationDetector,
        EnvironmentSection $envSection,
        IntegrationSection $integrationSection,
        CtaSection $ctaSection
    ) {

        $this->detector = $detector;
        $this->resolver = $resolver;
        $this->collisionDetector = $collisionDetector;
        $this->recommendationDetector = $recommendationDetector;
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
        $collisions = $this->collisionDetector->detect();
        $recommendations = $this->recommendationDetector->detect();
        $scenario = $this->resolveScenario($detection, $collisions);

        $actionKey = 'ppcp_upgrade_result_' . get_current_user_id();
        $action = (string) get_transient($actionKey);
        if ($action !== '') {
            delete_transient($actionKey);
        }

        // The cached detectors were created during plugins_loaded before PCP's init hook
        // updated woocommerce-ppcp-version. Re-check at render time when options are current.
        if (
            $action === 'updated' && $scenario !== Scenario::ONBOARDED
            && OnboardedPcpDetector::create()->isActive()
        ) {
            $scenario = Scenario::ONBOARDED;
        }

        $collapsed = in_array($action, ['installed', 'updated'], true);
        $hasBlockers = $this->envSection->hasBlockers();
        ?>
        <div class="wrap ppcp-wrap">
            <?php $this->renderHeader(); ?>
            <?php
            $this->renderContent(
                $scenario,
                $action,
                $hasBlockers,
                $detection,
                $collapsed,
                $collisions,
                $recommendations
            );
            ?>
        </div>
        <?php
    }

    private function renderHeader(): void
    {
        $title = __(
            'WooCommerce PayPal Payments Upgrade Readiness Tool',
            'paypal-payments-upgrade-readiness-tool'
        );
        $pluginPageUrl = admin_url(
            'plugin-install.php?tab=plugin-information'
            . '&plugin=woocommerce-paypal-payments&TB_iframe=true&width=772&height=826'
        );
        $pluginName = esc_html__(
            'WooCommerce PayPal Payments plugin',
            'paypal-payments-upgrade-readiness-tool'
        );
        $pluginLink = '<a href="' . esc_url($pluginPageUrl)
            . '" class="thickbox open-plugin-details-modal">'
            . $pluginName . '</a>';
        $subtitle = sprintf(
            /* translators: %s: WooCommerce PayPal Payments plugin name as a link */
            __(
                "Check your site's status before installing the new %s.",
                'paypal-payments-upgrade-readiness-tool'
            ),
            $pluginLink
        );
        ?>
        <h1 class="wp-heading-inline"><?= esc_html($title) ?></h1>
        <p class="ppcp-subtitle"><?= wp_kses_post($subtitle) ?></p>
        <?php
    }

    /** @param list<string> $collisions */
    private function resolveScenario(DetectionResult $detection, array $collisions): string
    {
        $scenario = $this->resolver->resolve($detection);
        if ($collisions !== [] && $scenario !== Scenario::ONBOARDED) {
            return Scenario::COLLISION;
        }
        return $scenario;
    }

    /**
     * @param list<string> $collisions
     * @param list<string> $recommendations
     */
    private function renderContent(
        string $scenario,
        string $action,
        bool $hasBlockers,
        DetectionResult $detection,
        bool $collapsed,
        array $collisions,
        array $recommendations
    ): void {

        if ($scenario === Scenario::ONBOARDED) {
            $this->ctaSection->renderOnboarded();
            return;
        }

        $this->renderBanner($hasBlockers, $detection, $collisions, $recommendations);
        ?>
        <div class="ppcp-cards">
            <?php $this->envSection->render($collapsed); ?>
            <?php
            $this->integrationSection->render($detection, $collapsed, $collisions, $recommendations);
            ?>
            <?php $this->renderCtaCard($scenario, $action, $hasBlockers, $collisions); ?>
        </div>
        <?php
    }

    /** @param list<string> $collisions */
    private function renderCtaCard(
        string $scenario,
        string $action,
        bool $hasBlockers,
        array $collisions
    ): void {

        if ($scenario === Scenario::COLLISION) {
            $this->ctaSection->renderCollision($collisions);
            return;
        }

        $this->ctaSection->render($scenario, $action, $hasBlockers);
    }

    /**
     * @param list<string> $collisions
     * @param list<string> $recommendations
     */
    private function renderBanner(
        bool $hasBlockers,
        DetectionResult $detection,
        array $collisions,
        array $recommendations
    ): void {

        if ($collisions !== []) {
            $this->renderCollisionBanner();
            return;
        }

        if ($hasBlockers) {
            $this->renderErrorBanner();
            return;
        }

        if ($this->hasAlertCondition($detection) || $recommendations !== []) {
            $this->renderRecommendationBanner();
            return;
        }

        $this->renderSuccessBanner();
    }

    private function renderSuccessBanner(): void
    {
        $bold = __('All good!', 'paypal-payments-upgrade-readiness-tool');
        $body = __(
            'Your site meets every requirement. You can proceed with the installation safely.',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="ppcp-banner ppcp-banner--success" role="status">
            <p><strong><?= esc_html($bold) ?></strong> <?= esc_html($body) ?></p>
        </div>
        <?php
    }

    private function renderErrorBanner(): void
    {
        $bold = __(
            'One little thing needs your attention.',
            'paypal-payments-upgrade-readiness-tool'
        );
        $body = __(
            'One or more environment requirements need updating before you can proceed. You can do it right from here.',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="ppcp-banner ppcp-banner--error" role="alert">
            <p><strong><?= esc_html($bold) ?></strong> <?= esc_html($body) ?></p>
        </div>
        <?php
    }

    private function renderCollisionBanner(): void
    {
        $bold = __('Incompatible plugin detected.', 'paypal-payments-upgrade-readiness-tool');
        $body = __(
            'One or more active plugins are known to conflict with WooCommerce PayPal Payments. Contact support before proceeding.',
            'paypal-payments-upgrade-readiness-tool'
        );
        ?>
        <div class="ppcp-banner ppcp-banner--warning" role="alert">
            <p><strong><?= esc_html($bold) ?></strong> <?= esc_html($body) ?></p>
        </div>
        <?php
    }

    private function renderRecommendationBanner(): void
    {
        $text = __(
            "Your setup needs a little extra care. We recommend checking with our support team before proceeding — they'll make sure everything goes smoothly. You can still complete the upgrade yourself.",
            'paypal-payments-upgrade-readiness-tool'
        );
        $contactLabel = __('Contact support', 'paypal-payments-upgrade-readiness-tool');
        ?>
        <div class="ppcp-banner ppcp-banner--warning" role="alert">
            <p>
                <?= esc_html($text) ?>
                <a href="#ppcp-step3-support"><?= esc_html($contactLabel) ?></a>.
            </p>
        </div>
        <?php
    }

    private function hasAlertCondition(DetectionResult $detection): bool
    {
        $legacyKeys = array_values(array_filter(
            $detection->activeIntegrations(),
            static function (string $key): bool {
                return $key !== 'current_pcp'
                    && $key !== 'onboarded_pcp'
                    && $key !== 'outdated_pcp';
            }
        ));

        return count($legacyKeys) > 1;
    }
}
