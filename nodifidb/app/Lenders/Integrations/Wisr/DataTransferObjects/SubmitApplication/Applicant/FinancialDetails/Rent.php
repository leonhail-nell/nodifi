<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails;

use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Enum\Values\Lookups\Wisr\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Spatie\DataTransferObject\DataTransferObject;

final class Rent extends DataTransferObject
{
    public bool $isRentShared;

    public Money $monthlyServiceability;

    public Money $rentalAmount;

    public ?string $rentDeclared;

    public Frequency $rentFrequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'monthlyServiceability' => Money::make($parameters['monthlyServiceability'] ?? null),
            'rentFrequency' => Frequency::from($parameters['rentFrequency']),
            'rentalAmount' => Money::make($parameters['rentalAmount'] ?? null),
        ]));
    }

    public static function fromModel(Expense $expense): self
    {
        return new static([
            'isRentShared' => $expense->isShared(),
            'rentDeclared' => $expense->expense_kind->label,
            'rentFrequency' => Frequency::fromNodifi($expense->payment_frequency),
            'rentalAmount' => NormalisePaymentFrequency::make(
                NodifiFrequency::from($expense->payment_frequency),
                $expense->payment_amount ?: 0
            )->toMonthly(),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'monthlyServiceability' => $this->monthlyServiceability->toFloat(),
            'rentalAmount' => $this->rentalAmount->toFloat(),
            'rentFrequency' => (string) $this->rentFrequency,
        ]);
    }
}
