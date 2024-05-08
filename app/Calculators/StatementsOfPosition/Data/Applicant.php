<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Data\Data;

class Applicant extends Data
{
    public function __construct(
        public string $name,
        public ApplicantType $applicantType,
        public ?int $identifier = null,
    ) {
    }
}
