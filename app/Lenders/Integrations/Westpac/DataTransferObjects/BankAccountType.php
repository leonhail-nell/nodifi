<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class BankAccountType extends DataTransferObject
{
    public ?string $BSB;

    public ?string $account;
}
