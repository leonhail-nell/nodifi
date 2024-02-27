<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\CreditHistory;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Expense;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Income;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Licence;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Other;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Personal;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential;
use App\Models\Application\Expense as NodifiExpense;
use App\Models\Application\Income as NodifiIncome;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Individual extends DataTransferObject
{
    public Personal $personal;

    public Residential $residential;

    public Licence $licence;

    public Employment $employment;

    public CreditHistory $creditHistory;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Income[] */
    public array $incomes;

    public Liability $liabilities;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Expense[] */
    public array $expenses;

    public Other $other;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'personal' => Personal::fromPerson($person),
            'residential' => Residential::fromPerson($person),
            'licence' => Licence::fromPerson($person),
            'employment' => Employment::fromPerson($person),
            'creditHistory' => CreditHistory::fromPerson($person),
            'incomes' => self::mapIncomes($person),
            'liabilities' => Liability::fromPerson($person),
            'expenses' => self::mapExpenses($person),
            'other' => Other::fromPerson($person),
        ]);
    }

    private static function mapIncomes($person): array
    {
        return $person->incomes
            ->reject->isPrevious()
            ->map(fn (NodifiIncome $income) => Income::fromIncome($income))
            ->values()
            ->toArray();
    }

    private static function mapExpenses($person): array
    {
        return $person->expenses
            ->reject->isLivingExpenses()
            ->filter->doesntHaveLiability()
            ->map(fn (NodifiExpense $expense) => Expense::fromExpense($expense))
            ->values()
            ->toArray();
    }
}
