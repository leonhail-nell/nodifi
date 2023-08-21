<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Lenders\Integrations\Money3\Enum\Frequency;
use App\Lenders\Integrations\Money3\Enum\IncomeType;
use App\Lenders\Integrations\Money3\Enum\ProfitType;
use App\Models\Application\Income as IncomeModel;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;

final class Income extends DataTransferObject
{
    public Money $amount;

    public ?string $employmentId;

    public Frequency $frequency;

    public IncomeType $incomeType;

    public ?bool $isCurrent;

    public ProfitType $netOrGross;

    public ?string $note;

    /**
     * Array of applicantIds from the Applicant object
     */
    public array $owners;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make($parameters['amount']),
            'frequency' => Frequency::from($parameters['frequency']),
            'incomeType' => IncomeType::from($parameters['incomeType']),
            'netOrGross' => ProfitType::from($parameters['netOrGross']),
        ]));
    }

    public static function fromModel(IncomeModel $income): self
    {
        return new self([
            'employmentId' => $income->isPAYGEmployment() ? '{'.$income->external_identifier.'}' : null,
            'owners' => self::setOwner($income->people),
            'incomeType' => IncomeType::fromNodifi($income->income_kind),
            'frequency' => Frequency::monthly(),
            'amount' => NormalisePaymentFrequency::make(
                NodifiFrequency::tryFrom($income->income_period),
                $income->net_monthly_amount ?: 0,
            )->toMonthly(),
            'netOrGross' => ProfitType::net(),
            'isCurrent' => $income->isCurrent(),
        ]);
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
