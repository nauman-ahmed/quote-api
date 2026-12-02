<?php

declare(strict_types=1);

namespace App\Pricing;

/**
 * The coverage levels a customer can choose for home contents insurance (Hausrat).
 * A "backed enum": each case has a string value, so it can be stored in a database
 * or read from a request with CoverageType::from('basic').
 */
enum CoverageType: string
{
    case Basic = 'basic';
    case Comfort = 'comfort';
    case Premium = 'premium';

    /**
     * All allowed string values, e.g. for request validation.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }

    /** How much more expensive this coverage is than Basic. */
    public function priceFactor(): float
    {
        return match ($this) {
            self::Basic => 1.0,
            self::Comfort => 1.3,
            self::Premium => 1.6,
        };
    }
}
