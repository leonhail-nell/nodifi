<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\CommercialScenarios\Requests\UpdateScenarioEntityRequest;
use App\Data\Concerns\ResolvesFromRequests;
use App\Data\Data;
use Spatie\LaravelData\Optional;

final class UpdateCommercialScenarioEntityData extends Data
{
    use ResolvesFromRequests;

    public function __construct(
        public Optional|string $business_id,
    ) {}

    public static function fromUpdateScenarioEntityRequest(UpdateScenarioEntityRequest $request)
    {
        return new self(
            business_id: $request->optional('businessId'),
        );
    }
}
