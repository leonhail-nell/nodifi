<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Lenders\Integrations\FinanceOne\Enum\ExpenseType;
use App\Lenders\Integrations\FinanceOne\Enum\Frequency;
use App\Models\Application\Expense as NodifiExpense;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class Expense extends DataTransferObject
{
    public ExpenseType $type;

    public Money $value;

    public Frequency $frequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => ExpenseType::from($parameters['type']),
            'value' => Money::make($parameters['value']),
            'frequency' => Frequency::from($parameters['frequency']),
        ]));
    }

    public static function fromExpense(NodifiExpense $expense): self
    {
        return new self([
            'type' => ExpenseType::fromNodifi(ExpenseKind::tryFrom($expense->kind->parent->name)),
            'value' => $expense->payment_amount,
            'frequency' => Frequency::fromNodifi($expense->payment_frequency),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'value',
        ]), [
            'value' => $this->value->toDecimal(),
        ]);
    }
}
