<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin;

use Inpsyde\Modularity\Module\ExecutableModule;
use Inpsyde\Modularity\Module\ModuleClassNameIdTrait;
use Inpsyde\Modularity\Module\ServiceModule;
use Psr\Container\ContainerInterface;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Installer\InstallController;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Installer\PluginInstaller;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section\CtaSection;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section\EnvironmentSection;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section\IntegrationSection;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section\ToolsPage;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support\ContactController;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support\SnapshotBuilder;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support\SupportFormRenderer;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityChecker;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Collision\CollisionDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\LegacyIntegrationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Recommendation\RecommendationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\ScenarioResolver;

class AdminModule implements ServiceModule, ExecutableModule
{
    use ModuleClassNameIdTrait;

    public function services(): array
    {
        return [
            EnvironmentSection::class => static function (ContainerInterface $c): EnvironmentSection {
                return new EnvironmentSection(
                    $c->get(CompatibilityChecker::class),
                    new SupportFormRenderer('environment')
                );
            },
            CtaSection::class => static function (): CtaSection {
                return new CtaSection(new SupportFormRenderer('cta'));
            },
            IntegrationSection::class => static function (): IntegrationSection {
                return new IntegrationSection(new SupportFormRenderer('integration'));
            },
            PluginInstaller::class => static function (): PluginInstaller {
                require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
                require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
                require_once ABSPATH . 'wp-admin/includes/plugin.php';
                require_once ABSPATH . 'wp-admin/includes/file.php';
                require_once ABSPATH . 'wp-admin/includes/misc.php';

                return new PluginInstaller(new \Plugin_Upgrader(new \WP_Ajax_Upgrader_Skin()));
            },
            InstallController::class => static function (ContainerInterface $c): InstallController {
                return new InstallController($c->get(PluginInstaller::class));
            },
            SnapshotBuilder::class => static function (ContainerInterface $c): SnapshotBuilder {
                return new SnapshotBuilder(
                    $c->get(CompatibilityChecker::class),
                    $c->get(LegacyIntegrationDetector::class),
                    $c->get(ScenarioResolver::class)
                );
            },
            ContactController::class => static function (ContainerInterface $c): ContactController {
                require_once ABSPATH . 'wp-admin/includes/file.php';
                return new ContactController($c->get(SnapshotBuilder::class));
            },
            ToolsPage::class => static function (ContainerInterface $c): ToolsPage {
                return new ToolsPage(
                    $c->get(LegacyIntegrationDetector::class),
                    $c->get(ScenarioResolver::class),
                    $c->get(CollisionDetector::class),
                    $c->get(RecommendationDetector::class),
                    $c->get(EnvironmentSection::class),
                    $c->get(IntegrationSection::class),
                    $c->get(CtaSection::class)
                );
            },
        ];
    }

    public function run(ContainerInterface $container): bool
    {
        $page = $container->get(ToolsPage::class);
        assert($page instanceof ToolsPage);

        $basename = $container->get('paypal-ppcp-upgrade.plugin-basename');
        assert(is_string($basename));

        $pluginUrl = $container->get('paypal-ppcp-upgrade.plugin-url');
        assert(is_string($pluginUrl));

        $controller = $container->get(InstallController::class);
        assert($controller instanceof InstallController);

        $contactController = $container->get(ContactController::class);
        assert($contactController instanceof ContactController);

        /**
         * Registers the "PayPal Upgrade Readiness" entry under WP Admin → Tools.
         */
        add_action('admin_menu', [$page, 'register']);

        /**
         * Enqueues the tools-page stylesheet only on our admin page.
         */
        add_action(
            'admin_enqueue_scripts',
            static function (string $hookSuffix) use ($pluginUrl): void {
                if ($hookSuffix !== 'tools_page_paypal-ppcp-upgrade-readiness') {
                    return;
                }
                add_thickbox();
                wp_enqueue_style(
                    'ppcp-upgrade-tools',
                    $pluginUrl . 'assets/css/index.css',
                    [],
                    '1.0.0'
                );
                wp_enqueue_script(
                    'ppcp-upgrade-tools',
                    $pluginUrl . 'assets/js/index.js',
                    [],
                    '1.0.0',
                    true
                );
            }
        );

        /**
         * Prepends an "Upgrade Assistant" link to this plugin's row on the Plugins screen.
         */
        add_filter(
            'plugin_action_links_' . $basename,
            static function (array $links): array {
                $url = admin_url('tools.php?page=paypal-ppcp-upgrade-readiness');
                $label = __('Upgrade Assistant', 'paypal-payments-upgrade-readiness-tool');
                $link = '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
                return array_merge(['settings' => $link], $links);
            }
        );

        /**
         * Handles the one-click PCP install form submission.
         */
        add_action('admin_post_paypal_ppcp_install', [$controller, 'handleInstall']);

        /**
         * Handles the one-click PCP update form submission.
         */
        add_action('admin_post_paypal_ppcp_update', [$controller, 'handleUpdate']);

        /**
         * Handles the Contact Support form submission.
         */
        add_action('admin_post_paypal_ppcp_contact_support', [$contactController, 'handle']);

        return true;
    }
}
