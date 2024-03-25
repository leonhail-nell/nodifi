<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Equifax\Enums\ConsumerAccountTypeCode;

class ConsumerAccountType extends AccountType
{
    public function __construct(
        public ?ConsumerAccountTypeCode $code,
    ) {
    }

    public static function fromString(string $string): self
    {
        return new static(
            code: ConsumerAccountTypeCode::tryFrom($string),
        );
    }
}
