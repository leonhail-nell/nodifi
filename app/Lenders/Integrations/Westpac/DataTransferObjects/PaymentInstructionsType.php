<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class PaymentInstructionsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PaymentInstructionType[]|null */
    public ?array $paymentInstruction;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
