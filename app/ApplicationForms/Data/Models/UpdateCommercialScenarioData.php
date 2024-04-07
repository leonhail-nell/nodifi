<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\CommercialScenarios\Requests\UpdateScenarioRequest;
use App\Data\Data;
use Spatie\LaravelData\Attributes\WithoutValidation;
use Spatie\LaravelData\Optional;

class UpdateCommercialScenarioData extends Data
{
    public function __construct(
        #[WithoutValidation]
        public Optional|string $name,
        #[WithoutValidation]
        public Optional|string $description,
        #[WithoutValidation]
        public Optional|string $security_comments,
        #[WithoutValidation]
        public Optional|string $proposed_credit_conditions,
        #[WithoutValidation]
        public Optional|string $proposed_pricing,
        #[WithoutValidation]
        public Optional|string $recommendations,
    ) {
    }

    public static function fromRequest(UpdateScenarioRequest $request): self
    {
        return new static(
            name: $request->optional('name', default: ''),
            description: $request->optional('description', default: ''),
            security_comments: $request->optional('securityComments', default: ''),
            proposed_credit_conditions: $request->optional('proposedCreditConditions', default: ''),
            proposed_pricing: $request->optional('proposedPricing', default: ''),
            recommendations: $request->optional('recommendations', default: '')
        );
    }
}
