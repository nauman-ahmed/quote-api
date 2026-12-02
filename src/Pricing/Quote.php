<?php

declare(strict_types=1);

namespace App\Pricing;

/**
 * The offer shown to the customer.
 * Money is stored as integer cents, never as a float, to avoid rounding errors.
 */
final readonly class Quote
{
    public function __construct(
        public string $tariffName,
        public CoverageType $coverage,
        public int $monthlyPremiumCents,
        public int $deductible,
    ) {
    }

    public function monthlyPremiumFormatted(): string
    {
        return number_format($this->monthlyPremiumCents / 100, 2, ',', '.') . ' €';
    }

    /** @return array<string, string|int> */
    public function toArray(): array
    {
        return [
            'tariffName' => $this->tariffName,
            'coverage' => $this->coverage->value,
            'monthlyPremiumCents' => $this->monthlyPremiumCents,
            'monthlyPremium' => $this->monthlyPremiumFormatted(),
            'deductible' => $this->deductible,
        ];
    }
}
