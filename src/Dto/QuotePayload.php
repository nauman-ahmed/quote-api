<?php

declare(strict_types=1);

namespace App\Dto;

use App\Pricing\CoverageType;
use App\Pricing\QuoteRequest;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The JSON body of POST /quote.
 * Symfony maps the request body onto this class (#[MapRequestPayload] in the controller)
 * and validates these constraints before the controller runs.
 * If validation fails, Symfony returns 422 with the list of errors.
 */
final readonly class QuotePayload
{
    public function __construct(
        #[Assert\NotNull]
        #[Assert\Range(min: 18, max: 120)]
        public ?int $age = null,

        #[Assert\NotBlank]
        #[Assert\Choice(callback: [CoverageType::class, 'values'])]
        public ?string $coverage = null,

        #[Assert\NotNull]
        #[Assert\Choice(choices: QuoteRequest::ALLOWED_DEDUCTIBLES)]
        public ?int $deductible = null,
    ) {
    }

    /** Convert the validated HTTP input into the domain object. */
    public function toQuoteRequest(): QuoteRequest
    {
        return new QuoteRequest(
            age: (int) $this->age,
            coverage: CoverageType::from((string) $this->coverage),
            deductible: (int) $this->deductible,
        );
    }
}
