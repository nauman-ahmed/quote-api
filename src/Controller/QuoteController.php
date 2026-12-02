<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\QuotePayload;
use App\Pricing\PremiumCalculator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Thin controller: read the request, call the domain service, return JSON.
 * No pricing logic lives here.
 */
final class QuoteController extends AbstractController
{
    public function __construct(
        // Autowiring: Symfony sees the interface and injects its only implementation,
        // HouseholdPremiumCalculator. No YAML needed.
        private readonly PremiumCalculator $calculator,
    ) {
    }

    #[Route('/quote', name: 'quote_create', methods: ['POST'], format: 'json')]
    public function __invoke(#[MapRequestPayload] QuotePayload $payload): JsonResponse
    {
        $quote = $this->calculator->calculate($payload->toQuoteRequest());

        // 200, not 201: calculating a quote does not create a stored resource.
        return $this->json($quote->toArray());
    }
}
