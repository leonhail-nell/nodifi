<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;

use App\Models\Application\Loan;
use Spatie\DataTransferObject\DataTransferObject;

final class DirectDebitBankAccount extends DataTransferObject
{
    public ?string $accountName;

    public ?string $accountNumber;

    public ?string $bsb;

    public static function fromModel(Loan $loan): self
    {
        return new static([
            'accountName' => $loan->bank_account_name,
            'accountNumber' => $loan->bank_account_number,
            'bsb' => $loan->bank_bsb_number,
        ]);
    }
}
