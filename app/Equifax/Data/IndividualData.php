<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\Data\Address\AddressesData;
use App\Equifax\Enums\Gender;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithoutValidation;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Optional;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

class IndividualData extends Data
{
    public function __construct(
        #[WithoutValidation]
        public CurrentNameData $currentName,
        #[WithoutValidation]
        public AddressesData $addresses,
        #[WithoutValidation]
        public DriversLicenseData $driversLicence,
        #[MapInputName('gender')]
        public Gender $genderCode,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d')]
        public CarbonImmutable $dateOfBirth,
        #[WithoutValidation]
        public Optional|EmploymentData $employment,
    ) {
    }
}
