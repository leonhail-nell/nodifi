<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\IncomeStatusOnOrBeforeSettlement;
use App\Nodifi\Lixi\Enum\RentalIncomeBasis;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

class RentalIncome extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?RentalIncomeBasis $basis;

    /** @var float|int|null */
    public $confidencePercentage;

    public ?CarbonInterface $endDate;

    public ?YesNo $evidenceOfTenancy;

    public ?FrequencyFull $frequency;

    public ?YesNo $guaranteedRent;

    public ?string $guaranteedRentReason;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    /** @var float|int|null */
    public $netRentalAmount;

    public ?FrequencyFull $netRentalAmountFrequency;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RentalIncome\PropertyPart[]|null */
    public ?array $propertyPart;

    /** @var float|int|null */
    public $rentalAmount;

    public ?YesNo $shortTermRentalAccommodation;

    public ?string $shortTermRentalDescription;

    public ?CarbonInterface $startDate;

    public ?CarbonInterface $valuedDate;

    public ?string $x_Owner;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'basis' => RentalIncomeBasis::tryFrom(data_get($parameters, 'basis')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'evidenceOfTenancy' => YesNo::tryFrom(data_get($parameters, 'evidenceOfTenancy')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'guaranteedRent' => YesNo::tryFrom(data_get($parameters, 'guaranteedRent')),
            'incomeStatusOnOrBeforeSettlement' => IncomeStatusOnOrBeforeSettlement::tryFrom(data_get($parameters, 'incomeStatusOnOrBeforeSettlement')),
            'netRentalAmountFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'netRentalAmountFrequency')),
            'shortTermRentalAccommodation' => YesNo::tryFrom(data_get($parameters, 'shortTermRentalAccommodation')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'valuedDate' => $this->parseDate(data_get($parameters, 'valuedDate')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'end_date' => $this->endDate?->toDateString(),
            'income_period' => Frequency::monthly()->value,
            'income_situation' => IncomeSituation::secondary()->value,
            'investment_income' => $this->toMonthly(),
            'net_monthly_amount' => $this->toMonthly(),
            'start_date' => $this->startDate?->toDateString() ?: Date::today()->subDays(180)->toDateString(),
        ];
    }

    public function toMonthly(): float
    {
        return NormalisePaymentFrequency::make($this->frequency, $this->rentalAmount)->toMonthly();
    }

    public function references(): array
    {
        return [
            'x_Owner',
        ];
    }
}
