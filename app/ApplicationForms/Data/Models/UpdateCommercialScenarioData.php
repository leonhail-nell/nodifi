<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\CommercialScenarios\Requests\UpdateScenarioRequest;
use App\Data\Concerns\ResolvesFromRequests;
use App\Data\Data;
use App\Enums\CommercialLending\DebtServicingMethod;
use Spatie\LaravelData\Optional;

class UpdateCommercialScenarioData extends Data
{
    use ResolvesFromRequests;

    public function __construct(
        public Optional|string $name,
        public Optional|string $description,
        public Optional|string $security_comments,
        public Optional|string $proposed_credit_conditions,
        public Optional|string $proposed_pricing,
        public Optional|string $recommendations,
        public Optional|string $debt_servicing_method,
        public Optional|bool $is_primary,
    ) {}

    public static function fromRequest(UpdateScenarioRequest $request): self
    {
        return new static(
            name: $request->optional('name', default: ''),
            description: $request->optional('description', default: ''),
            security_comments: $request->optional('securityComments', default: ''),
            proposed_credit_conditions: $request->optional('proposedCreditConditions', default: ''),
            proposed_pricing: $request->optional('proposedPricing', default: ''),
            recommendations: $request->optional('recommendations', default: ''),
            debt_servicing_method: $request->optional(
                'debtServicingMethod',
                default: DebtServicingMethod::SelectBusinesses->value
            ),
            is_primary: $request->boolean('isPrimary')
        );
    }
}
