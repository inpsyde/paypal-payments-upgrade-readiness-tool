<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Recommendation;

class RecommendationDetector
{
    /** @var list<array{name: string, signal_type: string, signal: string}> */
    private array $entries;

    /**
     * @param list<array{name: string, signal_type: string, signal: string}> $entries
     */
    public function __construct(array $entries)
    {
        $this->entries = $entries;
    }

    public static function create(): self
    {
        return new self(RecommendationConfig::entries());
    }

    /** @return list<string> */
    public function detect(): array
    {
        $detected = [];
        foreach ($this->entries as $entry) {
            if ($this->signalActive($entry['signal_type'], $entry['signal'])) {
                $detected[] = $entry['name'];
            }
        }
        return $detected;
    }

    private function signalActive(string $type, string $signal): bool
    {
        if ($type === 'defined') {
            return defined($signal);
        }
        return class_exists($signal);
    }
}
