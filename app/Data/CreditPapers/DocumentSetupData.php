<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class DocumentSetupData extends Data
{
    public function __construct(
        public string $introduction,
        public string $businessBackground,
        public string $managementExperience,
    ) {
    }

    public static function fromDefaults(): self
    {
        return new static(
            introduction: '',
            businessBackground: '',
            managementExperience: ''
        );
    }
}
