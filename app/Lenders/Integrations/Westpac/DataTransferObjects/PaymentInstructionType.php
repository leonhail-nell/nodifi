<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class PaymentInstructionType extends DataTransferObject
{
    public string $UniqueID;

    public ?Money $amountPayable;

    public ?string $commencing;

    public ?string $upAndIncluding;

    public ?int $multiplier;

    public ?Enum\PaymentInstruction\Frequency $frequency;

    public ?Enum\YesNo $requiresValidation;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
