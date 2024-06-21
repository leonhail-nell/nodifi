<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\Data\Data;

class ContactPersonData extends Data
{
    public function __construct(
        public string $name,
        public string $landline,
        public string $directMobile,
    ) {
    }
}
