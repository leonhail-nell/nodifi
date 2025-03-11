<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Http\Helpers\LeadRelatedDataHelpers;
use App\Lenders\Integrations\SocietyOne\Enum\DebtRepaymentFrequency;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\DebtType;
use App\Models\Application\Liability;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Debt extends FlexibleDataTransferObject
{
    public Money $amountOwing;

    public bool $consolidate;

    public string $financialInstitution;

    public bool $jointMortgage;

    public Money $limit;

    public Money $repaymentAmount;

    public DebtRepaymentFrequency $repaymentFrequency;

    public DebtType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amountOwing' => Money::make(Arr::get($parameters, 'amountOwing')),
            'limit' => Money::make(Arr::get($parameters, 'limit')),
            'repaymentAmount' => Money::make(Arr::get($parameters, 'repaymentAmount')),
            'repaymentFrequency' => DebtRepaymentFrequency::from(Arr::get($parameters, 'repaymentFrequency')),
            'type' => DebtType::from(Arr::get($parameters, 'type')),
        ]));
    }

    public static function fromModel(Liability $liability): self
    {
        $jointMortgage = false;
        $kind = LeadRelatedDataHelpers::getMostParentKindName('Liability', $liability->kind->id);
        $type = DebtType::fromNodifi($kind);
        $sumClaimedMonthlyRepayment = $liability->isShared() ? Money::make($liability->expenses->sum('payment_amount'))->dividedBy(2)
            : $liability->expenses->sum('payment_amount');
        $frequency = $liability->expenses->pluck('payment_frequency')->first();

        if ($type->isMortgage() && $liability->people->count() > 1) {
            $jointMortgage = $liability->people->filter->isNonBorrower()->isNotEmpty();
        }

        return new static([
            'type' => $type,
            'financialInstitution' => $liability->financial_institution ?: $liability->kind->name,
            'consolidate' => $liability->isToBePaidOut(),
            'limit' => $liability->credit_limit ?: 0,
            'amountOwing' => $liability->amount_owing ?: 0,
            'repaymentAmount' => $sumClaimedMonthlyRepayment ?: 0,
            'repaymentFrequency' => DebtRepaymentFrequency::fromNodifi($frequency),
            'jointMortgage' => $jointMortgage,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'amountOwing' => $this->amountOwing->toInteger(),
            'limit' => $this->limit->toInteger(),
            'repaymentAmount' => $this->repaymentAmount->toInteger(),
            'repaymentFrequency' => (string) $this->repaymentFrequency,
            'type' => (string) $this->type,
        ]);
    }
}
