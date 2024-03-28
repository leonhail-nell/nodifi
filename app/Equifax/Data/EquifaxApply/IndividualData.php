<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Data\EquifaxApply\Address\AddressesData;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Data\IndividualData as BaseIndividualData;
use App\Equifax\Enums\Gender;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Optional;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class IndividualData extends BaseIndividualData
{
    public static function fromRequest(EquifaxApplyFormRequest $request): static
    {
        return new static(
            currentName: CurrentNameData::from($request),
            addresses: AddressesData::from($request),
            driversLicence: DriversLicenseData::from($request->only('driversLicenceNumber')),
            genderCode: Gender::from($request->input('gender')),
            dateOfBirth: Date::parse($request->input('dateOfBirth')),
            employment: $request->input('employerName') ? EmploymentData::from($request) : Optional::create()
        );
    }
}
