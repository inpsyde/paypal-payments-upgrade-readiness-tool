<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment;

class CompatibilityChecker
{
    private EnvironmentReader $environmentReader;

    public function __construct(EnvironmentReader $reader)
    {
        $this->environmentReader = $reader;
    }

    /**
     * @return list<CompatibilityResult>
     */
    public function check(): array
    {
        $env = $this->environmentReader->read();
        $min = RequirementsConfig::minimums();

        return [
            new CompatibilityResult(
                'PHP',
                $env['php'],
                $min['php'],
                version_compare($env['php'], $min['php'], '>=')
            ),
            new CompatibilityResult(
                'WordPress',
                $env['wp'],
                $min['wp'],
                version_compare($env['wp'], $min['wp'], '>=')
            ),
            new CompatibilityResult(
                'WooCommerce',
                $env['woocommerce'],
                $min['woocommerce'],
                version_compare($env['woocommerce'], $min['woocommerce'], '>=')
            ),
        ];
    }
}
