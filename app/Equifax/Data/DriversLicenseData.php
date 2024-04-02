<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use Spatie\LaravelData\Attributes\MapInputName;

class DriversLicenseData extends Data
{
    public function __construct(
        #[MapInputName('driversLicenceNumber')]
        public ?string $number = null,
    ) {
        if (blank($number)) {
            $this->number = null;
        }
    }
}
