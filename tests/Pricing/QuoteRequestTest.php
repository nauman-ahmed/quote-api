<?php

declare(strict_types=1);

namespace App\Tests\Pricing;

use App\Pricing\CoverageType;
use App\Pricing\QuoteRequest;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ValueError;

final class QuoteRequestTest extends TestCase
{
    #[DataProvider('invalidAges')]
    public function testRejectsInvalidAge(int $age): void
    {
        $this->expectException(InvalidArgumentException::class);

        new QuoteRequest($age, CoverageType::Basic, 0);
    }

    /** @return array<string, array{int}> */
    public static function invalidAges(): array
    {
        return [
            'minor' => [17],
            'negative' => [-1],
            'unrealistic' => [121],
        ];
    }

    public function testRejectsDeductibleTheTariffDoesNotOffer(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Deductible must be 0, 150 or 300 euros, got 200.');

        new QuoteRequest(30, CoverageType::Basic, 200);
    }

    public function testCoverageCanBeReadFromRequestString(): void
    {
        self::assertSame(CoverageType::Comfort, CoverageType::from('comfort'));
        self::assertNull(CoverageType::tryFrom('gold'));
    }

    public function testUnknownCoverageStringThrows(): void
    {
        $this->expectException(ValueError::class);

        CoverageType::from('gold');
    }
}
