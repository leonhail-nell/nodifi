<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Address\AddressesData;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Enums\Gender;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class SubjectIdentityData extends Data
{
    public function __construct(
        public CurrentNameData $currentName,
        public AddressesData $addresses,
        public DriversLicenseData $driversLicence,
        #[MapInputName('gender')]
        public Gender $genderCode,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d')]
        public CarbonInterface $dateOfBirth,
        public EmploymentData $employment,
    ) {
    }

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['dateOfBirth'] = Date::parse($properties['dateOfBirth']);
        $properties['currentName'] = $properties->only('familyName', 'firstGivenName', 'otherGivenName');
        $properties['addresses'] = [
            'address' => $properties->only('currentAddress', 'previousAddress')->values()->toArray(),
        ];
        $properties['driversLicence'] = $properties->only('driversLicenceNumber');
        $properties['employment'] = [
            'employer' => $properties->only('employerName')->toArray(),
        ];

        return $properties;
    }
}
