<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\LandAreaUnits;
use App\Nodifi\Lixi\Enum\OutgoingsPaidBy;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Duration;
use Carbon\CarbonInterface;

class Lease extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $currentRent;

    public ?FrequencyShort $currentRentFrequency;

    public ?FrequencyFull $incentiveFrequency;

    /** @var float|int|null */
    public $incentives;

    public ?CarbonInterface $leaseCommencementDate;

    public ?CarbonInterface $leaseExpiryDate;

    public ?CarbonInterface $leaseGrantedDate;

    public ?string $leaseNumber;

    public ?string $leaseRenewalOption;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Lease\Lessee[]|null */
    public ?array $lessee;

    /** @var float|int|null */
    public $lettableArea;

    public ?LandAreaUnits $lettableAreaUnits;

    /** @var float|int|null */
    public $outgoings;

    public ?FrequencyShort $outgoingsFrequency;

    public ?OutgoingsPaidBy $outgoingsPaidBy;

    /** @var float|int|null */
    public $passingRent;

    public ?string $permittedUse;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Lease\Property[]|null */
    public ?array $property;

    public ?int $rentFreeDays;

    /** @var float|int|null */
    public $rentGrowthPerAnnum;

    public ?Duration $term;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'currentRentFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'currentRentFrequency')),
            'incentiveFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'incentiveFrequency')),
            'leaseCommencementDate' => $this->parseDate(data_get($parameters, 'leaseCommencementDate')),
            'leaseExpiryDate' => $this->parseDate(data_get($parameters, 'leaseExpiryDate')),
            'leaseGrantedDate' => $this->parseDate(data_get($parameters, 'leaseGrantedDate')),
            'lettableAreaUnits' => LandAreaUnits::tryFrom(data_get($parameters, 'lettableAreaUnits')),
            'outgoingsFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'outgoingsFrequency')),
            'outgoingsPaidBy' => OutgoingsPaidBy::tryFrom(data_get($parameters, 'outgoingsPaidBy')),
        ]));
    }
}
