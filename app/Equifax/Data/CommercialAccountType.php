<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Equifax\Enums\CommercialAccountTypeCode;

class CommercialAccountType extends AccountType
{
    public function __construct(
        public ?CommercialAccountTypeCode $code,
    ) {
    }

    public static function fromString(string $string): self
    {
        return new static(
            code: CommercialAccountTypeCode::tryFrom($string),
        );
    }
}
