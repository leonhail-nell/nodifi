<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\Expenses\Requests\UpdateAccommodationExpenseRequest;
use App\ApplicationForms\People\Requests\CopyAddressRequest;
use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Data\Data;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Kinds;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Optional;

class UpdateOccupancyData extends Data
{
    public function __construct(
        public Optional|string|null $occupancy_situation,
        public Optional|string|null $residential_situation,
        public CarbonInterface|Optional|null $start_date,
        public CarbonInterface|Optional|null $end_date,
    ) {}

    public static function fromUpdateAddressRequest(CopyAddressRequest|UpdateAddressRequest $request): self
    {
        return new static(
            occupancy_situation: $request->optional('type'),
            residential_situation: $request->optional('situation'),
            start_date: $request->optional(
                'startDate',
                fn ($value) => Date::parse($value)->startOfDay()
            ),
            end_date: $request->optional(
                'endDate',
                fn ($value) => Date::parse($value)->startOfDay()
            )
        );
    }

    public static function fromUpdateAccommodationExpenseRequest(UpdateAccommodationExpenseRequest $request): self
    {
        return static::defaultOptional([
            'residential_situation' => $request->optional(
                'kind',
                fn ($value) => Kinds\Expense::from($value)->toResidentialSituation()->value
            ),
        ]);
    }

    public static function fromOccupancy(Occupancy $occupancy)
    {
        return new static(
            occupancy_situation: $occupancy->occupancy_situation,
            residential_situation: $occupancy->residential_situation,
            start_date: $occupancy->start_date,
            end_date: $occupancy->end_date
        );
    }
}
