<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\CommercialScenarios\Requests\CreateScenarioEntityRequest;
use App\Data\Concerns\ResolvesFromRequests;
use App\Data\Data;
use InvalidArgumentException;

final class UpdateCommercialScenarioEntityData extends Data
{
    use ResolvesFromRequests;

    public function __construct(
        public ?string $business_id,
        public ?string $person_id,
    ) {}

    public static function fromCreateScenarioEntityRequest(CreateScenarioEntityRequest $request)
    {
        return match (true) {
            $request->isForBusiness() => new self(
                business_id: $request->input('businessId'),
                person_id: null,
            ),
            $request->isForPerson() => new self(
                business_id: null,
                person_id: $request->input('personId'),
            ),
            default => throw new InvalidArgumentException('Invalid scenario entity request.'),
        };
    }
}
