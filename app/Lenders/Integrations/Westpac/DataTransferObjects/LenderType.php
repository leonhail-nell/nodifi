<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Expense;
use App\Models\Application\Liability;

final class LenderType extends DataTransferObject
{
    public ?Enum\Lender\LenderName $lenderName;

    public ?string $lenderFullName;

    public ?YesNo $existingCustomer;

    public ?AccountType $account;

    public static function fromLiability(Liability $liability): static
    {
        return self::fromFinancialInstitution($liability->financial_institution);
    }

    public static function fromExpense(Expense $expense): static
    {
        return self::fromFinancialInstitution($expense->financial_institution);
    }

    public static function fromFinancialInstitution(?string $financialInstitution): static
    {
        return new self([
            'lenderName' => Enum\Lender\LenderName::fromNodifi($financialInstitution),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
