<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails;

use App\Models\Application\Income;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Enum\Values\Lookups\Wisr\Frequency;
use App\Nodifi\Enum\Values\Lookups\Wisr\Income\Source;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Spatie\DataTransferObject\DataTransferObject;

final class OtherIncome extends DataTransferObject
{
    public Money $amount;

    public Frequency $frequency;

    public Source $source;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make($parameters['amount']),
            'frequency' => Frequency::from($parameters['frequency']),
            'source' => Source::from($parameters['source']),
        ]));
    }

    public static function fromModel(Income $income): self
    {
        return new self([
            'amount' => NormalisePaymentFrequency::make(
                NodifiFrequency::annual(),
                $income->isCentrelink()
                    ? $income->benefit_amount
                    : $income->net_monthly_amount
            )->toMonthly(),
            'frequency' => Frequency::monthly(),
            'source' => Source::fromNodifi($income->kind_id),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'amount' => $this->amount->toFloat(),
            'frequency' => (string) $this->frequency,
            'source' => (string) $this->source,
        ]);
    }
}
