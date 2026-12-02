<?php

declare(strict_types=1);

namespace App\Tests\Pricing;

use App\Pricing\CoverageType;
use App\Pricing\HouseholdPremiumCalculator;
use App\Pricing\QuoteRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class HouseholdPremiumCalculatorTest extends TestCase
{
    private HouseholdPremiumCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new HouseholdPremiumCalculator(basePriceCents: 500);
    }

    public function testBasicCoverageForAdultWithoutDeductibleCostsBasePrice(): void
    {
        $quote = $this->calculator->calculate(new QuoteRequest(30, CoverageType::Basic, 0));

        self::assertSame(500, $quote->monthlyPremiumCents);
        self::assertSame('5,00 €', $quote->monthlyPremiumFormatted());
        self::assertSame(CoverageType::Basic, $quote->coverage);
    }

    public function testAllFactorsAreCombined(): void
    {
        // 500 × 1.6 (premium) × 1.2 (under 25) × 0.8 (300 € deductible) = 768
        $quote = $this->calculator->calculate(new QuoteRequest(22, CoverageType::Premium, 300));

        self::assertSame(768, $quote->monthlyPremiumCents);
    }

    /** The boundaries are where off-by-one bugs hide, so each one is tested. */
    #[DataProvider('ageBoundaries')]
    public function testAgeBandBoundaries(int $age, int $expectedCents): void
    {
        $quote = $this->calculator->calculate(new QuoteRequest($age, CoverageType::Basic, 0));

        self::assertSame($expectedCents, $quote->monthlyPremiumCents);
    }

    /** @return array<string, array{int, int}> */
    public static function ageBoundaries(): array
    {
        return [
            'youngest allowed' => [18, 600],
            'last year of young band' => [24, 600],
            'first year of standard band' => [25, 500],
            'last year of standard band' => [59, 500],
            'first year of senior band' => [60, 550],
        ];
    }

    public function testHigherDeductibleGivesLowerPremium(): void
    {
        $none = $this->calculator->calculate(new QuoteRequest(40, CoverageType::Comfort, 0));
        $medium = $this->calculator->calculate(new QuoteRequest(40, CoverageType::Comfort, 150));
        $high = $this->calculator->calculate(new QuoteRequest(40, CoverageType::Comfort, 300));

        self::assertGreaterThan($medium->monthlyPremiumCents, $none->monthlyPremiumCents);
        self::assertGreaterThan($high->monthlyPremiumCents, $medium->monthlyPremiumCents);
    }

    public function testToArrayIsReadyForAJsonResponse(): void
    {
        $quote = $this->calculator->calculate(new QuoteRequest(30, CoverageType::Comfort, 150));

        self::assertSame([
            'tariffName' => 'Hausrat Standard',
            'coverage' => 'comfort',
            'monthlyPremiumCents' => 585,
            'monthlyPremium' => '5,85 €',
            'deductible' => 150,
        ], $quote->toArray());
    }
}
