<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use Spatie\LaravelData\Attributes\WithoutValidation;

class EmploymentData extends Data
{
    public function __construct(
        #[WithoutValidation]
        public EmployerData $employer,
    ) {
    }
}
