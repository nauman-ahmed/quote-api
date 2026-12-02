<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Functional tests: they boot the real Symfony kernel and send HTTP requests
 * through routing, validation, the controller and the calculator.
 */
final class QuoteControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testReturnsQuoteForValidRequest(): void
    {
        $this->postJson(['age' => 30, 'coverage' => 'comfort', 'deductible' => 150]);

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('content-type', 'application/json');
        self::assertSame([
            'tariffName' => 'Hausrat Standard',
            'coverage' => 'comfort',
            'monthlyPremiumCents' => 585,
            'monthlyPremium' => '5,85 €',
            'deductible' => 150,
        ], $this->responseJson());
    }

    /** @param array<string, mixed> $body */
    #[DataProvider('invalidBodies')]
    public function testRejectsInvalidInputWith422(array $body, string $invalidField): void
    {
        $this->postJson($body);

        self::assertResponseStatusCodeSame(422);
        $fields = array_column($this->responseJson()['violations'], 'propertyPath');
        self::assertContains($invalidField, $fields);
    }

    /** @return array<string, array{array<string, mixed>, string}> */
    public static function invalidBodies(): array
    {
        return [
            'too young' => [['age' => 17, 'coverage' => 'basic', 'deductible' => 0], 'age'],
            'unknown coverage' => [['age' => 30, 'coverage' => 'gold', 'deductible' => 0], 'coverage'],
            'deductible not offered' => [['age' => 30, 'coverage' => 'basic', 'deductible' => 200], 'deductible'],
            'missing age' => [['coverage' => 'basic', 'deductible' => 0], 'age'],
        ];
    }

    public function testRejectsMalformedJson(): void
    {
        $this->client->request('POST', '/quote', server: ['CONTENT_TYPE' => 'application/json'], content: '{not json');

        self::assertResponseStatusCodeSame(400);
    }

    public function testOnlyPostIsAllowed(): void
    {
        $this->client->request('GET', '/quote');

        self::assertResponseStatusCodeSame(405);
    }

    /** @param array<string, mixed> $body */
    private function postJson(array $body): void
    {
        $this->client->request(
            'POST',
            '/quote',
            server: ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'],
            content: json_encode($body, JSON_THROW_ON_ERROR),
        );
    }

    /** @return array<string, mixed> */
    private function responseJson(): array
    {
        return json_decode((string) $this->client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);
    }
}
