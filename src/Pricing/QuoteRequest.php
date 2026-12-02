<?php

declare(strict_types=1);

namespace App\Pricing;

use InvalidArgumentException;

/**
 * What the customer enters in the comparison form.
 * Validated in the constructor, so an invalid request can never exist.
 */
final readonly class QuoteRequest
{
    /** Deductibles (Selbstbeteiligung) in euros that the tariff offers. */
    public const ALLOWED_DEDUCTIBLES = [0, 150, 300];

    public function __construct(
        public int $age,
        public CoverageType $coverage,
        public int $deductible,
    ) {
        if ($age < 18 || $age > 120) {
            throw new InvalidArgumentException("Age must be between 18 and 120, got {$age}.");
        }

        if (!in_array($deductible, self::ALLOWED_DEDUCTIBLES, true)) {
            throw new InvalidArgumentException("Deductible must be 0, 150 or 300 euros, got {$deductible}.");
        }
    }
}
