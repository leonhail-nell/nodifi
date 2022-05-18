<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\IncomeStatusOnOrBeforeSettlement;
use App\Nodifi\Lixi\Enum\RentalIncomeBasis;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RentalIncome extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $x_Owner;

    /** @var float|int|null */
    public $confidencePercentage;

    /** @var float|int|null */
    public $netRentalAmount;

    /** @var float|int|null */
    public $rentalAmount;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?DateTimeImmutable $valuedDate;

    public ?FrequencyFull $frequency;

    public ?FrequencyShort $netRentalAmountFrequency;

    public ?IncomeStatusOnOrBeforeSettlement $incomeStatusOnOrBeforeSettlement;

    public ?RentalIncomeBasis $basis;

    public ?YesNo $evidenceOfTenancy;

    public ?YesNo $shortTermRentalAccommodation;

    public ?string $shortTermRentalDescription;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RentalIncome\PropertyPart[]|null */
    public ?array $propertyPart;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'basis' => RentalIncomeBasis::tryFrom(data_get($parameters, 'basis')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'evidenceOfTenancy' => YesNo::tryFrom(data_get($parameters, 'evidenceOfTenancy')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'incomeStatusOnOrBeforeSettlement' => IncomeStatusOnOrBeforeSettlement::tryFrom(data_get($parameters, 'incomeStatusOnOrBeforeSettlement')),
            'netRentalAmountFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'netRentalAmountFrequency')),
            'shortTermRentalAccommodation' => YesNo::tryFrom(data_get($parameters, 'shortTermRentalAccommodation')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'valuedDate' => $this->parseDate(data_get($parameters, 'valuedDate')),
        ]));
    }
}
