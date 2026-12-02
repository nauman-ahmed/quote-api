<?php

declare(strict_types=1);

namespace App\Pricing;

/**
 * A simple, made-up pricing rule for home contents insurance:
 * monthly premium = base price × coverage factor × age factor × deductible discount.
 */
final readonly class HouseholdPremiumCalculator implements PremiumCalculator
{
    public function __construct(
        private int $basePriceCents = 500,
        private string $tariffName = 'Hausrat Standard',
    ) {
    }

    public function calculate(QuoteRequest $request): Quote
    {
        $premium = $this->basePriceCents
            * $request->coverage->priceFactor()
            * $this->ageFactor($request->age)
            * $this->deductibleDiscount($request->deductible);

        return new Quote(
            tariffName: $this->tariffName,
            coverage: $request->coverage,
            monthlyPremiumCents: (int) round($premium),
            deductible: $request->deductible,
        );
    }

    private function ageFactor(int $age): float
    {
        return match (true) {
            $age < 25 => 1.2,
            $age < 60 => 1.0,
            default => 1.1,
        };
    }

    private function deductibleDiscount(int $deductible): float
    {
        // QuoteRequest already guarantees one of these values.
        return match ($deductible) {
            0 => 1.0,
            150 => 0.9,
            300 => 0.8,
        };
    }
}
