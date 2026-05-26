<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin;

use Inpsyde\Modularity\Module\ExecutableModule;
use Inpsyde\Modularity\Module\ModuleClassNameIdTrait;
use Inpsyde\Modularity\Module\ServiceModule;
use Psr\Container\ContainerInterface;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityChecker;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\LegacyIntegrationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\ScenarioResolver;

class AdminModule implements ServiceModule, ExecutableModule
{
    use ModuleClassNameIdTrait;

    public function services(): array
    {
        return [
            EnvironmentSection::class => static function (ContainerInterface $c): EnvironmentSection {
                return new EnvironmentSection($c->get(CompatibilityChecker::class));
            },
            IntegrationSection::class => static function (ContainerInterface $c): IntegrationSection {
                return new IntegrationSection(
                    $c->get(LegacyIntegrationDetector::class),
                    $c->get(ScenarioResolver::class),
                    $c->get(EnvironmentSection::class)
                );
            },
            ToolsPage::class => static function (ContainerInterface $c): ToolsPage {
                return new ToolsPage(
                    $c->get(EnvironmentSection::class),
                    $c->get(IntegrationSection::class)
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

        /**
         * Registers the "PayPal Upgrade Readiness" entry under WP Admin → Tools.
         */
        add_action('admin_menu', [$page, 'register']);

        /**
         * Prepends a "Settings" link to this plugin's row on the Plugins screen.
         */
        add_filter(
            'plugin_action_links_' . $basename,
            static function (array $links): array {
                $url = admin_url('tools.php?page=paypal-ppcp-upgrade-readiness');
                $label = __('Settings', 'paypal-payments-upgrade-readiness-tool');
                $link = '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
                return array_merge(['settings' => $link], $links);
            }
        );

        return true;
    }
}
