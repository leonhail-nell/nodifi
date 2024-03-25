<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class PersonData extends Data
{
    public function __construct(
        public string $personId,
        public bool $hasPersonalDetails,
        public bool $hasIdInformation,
        public bool $hasCreditInformation,
        public bool $hasAddressHistory,
    ) {
    }
}
