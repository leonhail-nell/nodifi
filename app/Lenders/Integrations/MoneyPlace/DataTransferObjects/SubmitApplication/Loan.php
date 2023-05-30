<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\MoneyPlace\Enum\Frequency;
use App\Lenders\Integrations\MoneyPlace\Enum\LoanLender;
use App\Lenders\Integrations\MoneyPlace\Enum\LoanType;
use App\Models\Application\Liability;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

class Loan extends DataTransferObject
{
    public ?LoanLender $lender;

    public Money $owing;

    public bool $payout;

    public ?string $purpose;

    public Money $repayment;

    public Frequency $repaymentFrequency;

    public LoanType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'lender' => LoanLender::tryFrom($parameters['lender'] ?? null),
            'owing' => Money::make($parameters['owing']),
            'repayment' => Money::make($parameters['repayment']),
            'repaymentFrequency' => Frequency::from($parameters['repaymentFrequency']),
            'type' => LoanType::from($parameters['type']),
        ]));
    }

    public static function fromLiability(Liability $liability): self
    {
        return new static([
            'type' => LoanType::fromNodifi($liability->liability_kind),
            'lender' => LoanLender::fromNodifi($liability->financial_institution),
            'purpose' => $liability->liability_description,
            'owing' => $liability->amount_owing,
            'repayment' => $liability->expenses->first()->payment_amount,
            'repaymentFrequency' => $liability->expenses->first()->payment_frequency,
            'payout' => filter_var($liability->to_be_paid_out, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(
            array_merge(
                array_of_strings(parent::toArray(), except: [
                    'owing',
                    'payout',
                    'repayment',
                ]),
                [
                    'owing' => $this->owing->toInteger(),
                    'repayment' => $this->repayment->toInteger(),
                ]
            ), 'snake');
    }
}
