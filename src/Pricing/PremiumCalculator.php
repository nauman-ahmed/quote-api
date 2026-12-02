<?php

declare(strict_types=1);

namespace App\Pricing;

/**
 * Each insurer or tariff can have its own pricing rules.
 * Code that needs a price depends on this interface, not on a concrete class,
 * so a new tariff is a new class, and tests can swap in a fake.
 */
interface PremiumCalculator
{
    public function calculate(QuoteRequest $request): Quote;
}
