<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\DriverLicence;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Medicare;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Passport;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Identities extends DataTransferObject
{
    public ?DriverLicence $driverLicence;

    public ?Medicare $medicare;

    public ?Passport $passport;

    public static function fromModel(Person $person): self
    {
        return new static([
            'driverLicence' => DriverLicence::fromModel($person),
            'medicare' => Medicare::fromModel($person),
            'passport' => Passport::fromModel($person),
        ]);
    }
}
