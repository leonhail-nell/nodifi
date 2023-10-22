<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails;

use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Enum\Values\Lookups\Wisr\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Spatie\DataTransferObject\DataTransferObject;

final class PersonalLoan extends DataTransferObject
{
    public ?Money $balance;

    public string $financialInstitution;

    public ?bool $isForConsolidation;

    public ?bool $isJointLoan;

    public ?Money $repaymentAmount;

    public ?Frequency $repaymentFrequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'balance' => Money::make($parameters['balance']),
            'repaymentAmount' => Money::make($parameters['repaymentAmount']),
            'repaymentFrequency' => Frequency::from($parameters['repaymentFrequency']),
        ]));
    }

    public static function fromModel(Liability $liability): self
    {
        return new self([
            'financialInstitution' => $liability->financial_institution ?: 'N/A',
            'balance' => $liability->amount_owing,
            'repaymentAmount' => $liability->expenses->sum(
                fn (Expense $item) => NormalisePaymentFrequency::make(
                    NodifiFrequency::from($item->payment_frequency),
                    $item->payment_amount,
                )->toMonthly(),
            ),
            'repaymentFrequency' => Frequency::fromNodifi(data_get($liability, 'expenses.0.payment_frequency')),
            'isForConsolidation' => filter_var($liability->to_be_paid_out, FILTER_VALIDATE_BOOLEAN),
            'isJointLoan' => false,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'balance' => $this->balance->toFloat(),
            'repaymentAmount' => $this->repaymentAmount->toFloat(),
            'repaymentFrequency' => (string) $this->repaymentFrequency,
        ]);
    }
}
