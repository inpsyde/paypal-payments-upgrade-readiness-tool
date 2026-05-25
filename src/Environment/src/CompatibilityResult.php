<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment;

class CompatibilityResult
{
    private string $component;
    private string $detected;
    private string $required;
    private bool $passes;

    public function __construct(string $component, string $detected, string $required, bool $passes)
    {
        $this->component = $component;
        $this->detected = $detected;
        $this->required = $required;
        $this->passes = $passes;
    }

    public function component(): string
    {
        return $this->component;
    }

    public function detected(): string
    {
        return $this->detected;
    }

    public function required(): string
    {
        return $this->required;
    }

    public function passes(): bool
    {
        return $this->passes;
    }
}
