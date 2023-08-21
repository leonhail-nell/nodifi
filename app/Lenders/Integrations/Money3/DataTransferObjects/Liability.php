<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Lenders\Integrations\Money3\Enum\LiabilityType;
use App\Models\Application\Liability as NodifiLiability;
use App\Nodifi\Money\Money;

final class Liability extends DataTransferObject
{
    public Money $balanceAmount;

    public string $creditProvider;

    public ?string $expenseId;

    public ?bool $isCurrent;

    public LiabilityType $liabilityType;

    public ?Money $limit;

    public Money $monthlyPayment;

    public ?bool $monthlyRepaymentMinimum;

    public ?string $note;

    /**
     * Array of applicantIds from the Applicant object
     */
    public array $owners;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'balanceAmount' => Money::make($parameters['balanceAmount']),
            'liabilityType' => LiabilityType::from($parameters['liabilityType']),
            'limit' => Money::make($parameters['limit']),
            'monthlyPayment' => Money::make($parameters['monthlyPayment']),
        ]));
    }

    public static function fromModel(NodifiLiability $liability): self
    {
        return new self([
            'expenseId' => $liability->expenses->pluck('external_identifier')->implode(fn ($item) => '{'.$item.'}', ','),
            'owners' => self::setOwner($liability->people),
            'liabilityType' => LiabilityType::fromNodifi($liability->liability_kind),
            'balanceAmount' => $liability->amount_owing,
            'monthlyPayment' => $monthlyPayment = $liability->monthlyExpensePayment(),
            'creditProvider' => $liability->financial_institution,
            'limit' => $liability->credit_limit,
            'isCurrent' => true,
            'monthlyRepaymentMinimum' => (! empty($monthlyPayment)),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'balanceAmount',
            'isCurrent',
            'limit',
            'monthlyPayment',
            'monthlyRepaymentMinimum',
            'owners',
        ]), [
            'balanceAmount' => $this->balanceAmount->toFloat(),
            'limit' => $this->limit->toFloat(),
            'monthlyPayment' => $this->monthlyPayment->toFloat(),
        ]);
    }
}
