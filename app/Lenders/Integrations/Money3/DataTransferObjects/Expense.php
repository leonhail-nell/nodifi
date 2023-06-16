<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Lenders\Integrations\Money3\Enum\ExpenseType;
use App\Lenders\Integrations\Money3\Enum\Frequency;
use App\Models\Application\Expense as NodifiExpense;
use App\Nodifi\Money\Money;
use Illuminate\Support\Str;

final class Expense extends DataTransferObject
{
    /**
     * Amount may be instantiated as `null` and set later using `setAmount`
     */
    public ?Money $amount;

    /**
     * Expense Type may be instantiated as `null` and set later using `setExpenseType`
     */
    public ?ExpenseType $expenseType;

    public Frequency $frequency;

    /**
     * Id may be instantiated as `null` and set later using `setId`
     */
    public ?string $id;

    public ?bool $isCurrent;

    public ?string $note;

    /**
     * Array of applicantIds from the Applicant object
     */
    public array $owners;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make($parameters['amount'] ?? null),
            'frequency' => Frequency::from($parameters['frequency']),
            'expenseType' => ExpenseType::tryFrom($parameters['expenseType'] ?? null),
        ]));
    }

    public static function fromModel(NodifiExpense $expense): self
    {
        return new self([
            'id' => '{'.$expense->id.'}',
            'owners' => self::setOwner($expense->people),
            'expenseType' => ExpenseType::fromNodifi($expense->expense_kind),
            'frequency' => Frequency::fromNodifi($expense->payment_frequency),
            'amount' => $expense->payment_amount,
            'isCurrent' => true,
        ]);
    }

    public static function fromLivingExpense(NodifiExpense $livingExpense): self
    {
        return new self([
            'frequency' => Frequency::monthly(),
            'isCurrent' => true,
            'owners' => $livingExpense->people->pluck('id')
                ->map(fn ($item) => '{'.$item.'}')
                ->toArray(),
        ]);
    }

    public function setId(int $id, string $type): static
    {
        $this->id = '{expense-'.Str::kebab($type).'-'.$id.'}';

        return $this;
    }

    public function setAmount(float $amount): static
    {
        $this->amount = Money::make($amount);

        return $this;
    }

    public function setExpenseType(string $type): static
    {
        $this->expenseType = ExpenseType::from($type);

        return $this;
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'amount',
            'isCurrent',
            'owners',
        ]), [
            'amount' => $this->amount->toFloat(),
        ]);
    }
}
