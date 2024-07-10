<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\Data\Data;
use App\Nodifi\Enum\Values\State;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AddressData extends Data
{
    public function __construct(
        public string $streetNumber,
        public string $streetName,
        public string $streetType,
        public string $suburb,
        public ?State $state,
        public string $postcode,
        public string $fullAddress = '',
    ) {
    }
}
