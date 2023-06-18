<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\CreditHistory;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Expense;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Income;
use App\Models\Application\Business;
use App\Models\Application\Expense as NodifiExpense;
use App\Models\Application\Income as NodifiIncome;
use Spatie\DataTransferObject\DataTransferObject;

final class CommercialEntity extends DataTransferObject
{
    public CreditHistory $creditHistory;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Income[] */
    public array $incomes;

    public Liability $liabilities;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Expense[] */
    public array $expenses;

    public Entity $entity;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'creditHistory' => CreditHistory::fromPerson($business->application->getPrimaryPerson()),
            'incomes' => self::mapIncomes($business),
            'liabilities' => Liability::fromBusiness($business),
            'expenses' => self::mapExpenses($business),
            'entity' => Entity::fromBusiness($business),
        ]);
    }

    private static function mapIncomes($business): array
    {
        return $business->incomes
            ->reject->isPrevious()
            ->map(fn (NodifiIncome $income) => Income::fromIncome($income))
            ->values()
            ->toArray();
    }

    private static function mapExpenses($business): array
    {
        return $business->expenses
            ->reject->isLivingExpenses()
            ->map(fn (NodifiExpense $expense) => Expense::fromExpense($expense))
            ->values()
            ->toArray();
    }
}
