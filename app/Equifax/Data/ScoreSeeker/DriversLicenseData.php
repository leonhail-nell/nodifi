<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Data\Data;
use Spatie\LaravelData\Attributes\MapOutputName;

class DriversLicenseData extends Data
{
    public function __construct(
        #[MapOutputName('scor:number')]
        public ?string $driversLicenceNumber = null,
    ) {
        if (blank($driversLicenceNumber)) {
            $this->driversLicenceNumber = null;
        }
    }
}
