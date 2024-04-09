<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\CommercialScenarios\Requests\UpdateScenarioEntityRequest;
use App\Data\CommercialScenarios\FacilityData;
use App\Data\CommercialScenarios\SecurityData;
use App\Data\Concerns\ResolvesFromRequests;
use App\Data\Data;
use App\Enums\CommercialLending\Product;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\LaravelData\Optional;

class UpdateCommercialScenarioEntityData extends Data
{
    use ResolvesFromRequests;

    public function __construct(
        public Optional|string $business_id,
        #[DataCollectionOf(FacilityData::class)]
        public Optional|DataCollection $facilities,
        #[DataCollectionOf(SecurityData::class)]
        public Optional|DataCollection $securities,
    ) {
    }

    public static function fromUpdateScenarioEntityRequest(UpdateScenarioEntityRequest $request)
    {
        return new static(
            business_id: $request->optional('businessId'),
            securities: $request->has('securities')
                ? static::securitiesFromRequest($request)
                : Optional::create(),
            facilities: $request->has('facilities')
                ? static::facilitiesFromRequest($request)
                : Optional::create()
        );
    }

    private static function facilitiesFromRequest(UpdateScenarioEntityRequest $request): DataCollection
    {
        return FacilityData::collection($request
            ->collect('facilities')
            ->map(fn ($facility) => new FacilityData(
                key: data_get($facility, 'key'),
                product: Product::tryFromNull(data_get($facility, 'product')),
                existingLoan: filled($existingLoan = data_get($facility, 'existingLoan'))
                    ? Money::make($existingLoan)
                    : null,
                existingRepayment: filled($existingRepayment = data_get($facility, 'existingRepayment'))
                    ? Money::make($existingRepayment)
                    : null,
                proposedLoan: filled($proposedLoan = data_get($facility, 'proposedLoan'))
                    ? Money::make($proposedLoan)
                    : null,
                proposedRepayment: filled($proposedRepayment = data_get($facility, 'proposedRepayment'))
                    ? Money::make($proposedRepayment)
                    : null,
                lender: data_get($facility, 'lender') ?: '',
                securedBy: data_get($facility, 'securedBy') ?: [],
            ))
        );
    }

    public static function securitiesFromRequest(UpdateScenarioEntityRequest $request)
    {
        return SecurityData::collection($request
            ->collect('securities')
            ->map(fn ($security) => new SecurityData(
                key: data_get($security, 'key'),
                description: data_get($security, 'description') ?: ''
            ))
        );
    }
}
