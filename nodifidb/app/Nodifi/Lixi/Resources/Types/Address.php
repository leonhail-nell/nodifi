<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AddressType;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\DataSource;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Address\DeliveryPoint;
use App\Nodifi\Lixi\Resources\Types\Address\DXBox;
use App\Nodifi\Lixi\Resources\Types\Address\NonStandard;
use App\Nodifi\Lixi\Resources\Types\Address\POBox;
use App\Nodifi\Lixi\Resources\Types\Address\Standard;

class Address extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $australianPostCode;

    public ?AuState $australianState;

    public ?string $city;

    public ?CountryCode $country;

    public ?DataSource $dataSource;

    public ?DeliveryPoint $deliveryPoint;

    public ?DXBox $DXBox;

    public ?string $GNAF_ID;

    /** @var float|int|null */
    public $latitude;

    public ?string $LGAName;

    /** @var float|int|null */
    public $longitude;

    public ?NonStandard $nonStandard;

    public ?string $overseasPostCode;

    public ?string $overseasState;

    public ?POBox $POBox;

    public ?Standard $standard;

    public ?string $suburb;

    public ?YesNo $TBAAddress;

    public ?AddressType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'TBAAddress' => YesNo::tryFrom(data_get($parameters, 'TBAAddress')),
            'australianState' => AuState::tryFrom(data_get($parameters, 'australianState')),
            'country' => CountryCode::tryFrom(data_get($parameters, 'country')),
            'dataSource' => DataSource::tryFrom(data_get($parameters, 'dataSource')),
            'type' => AddressType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function toNodifi(): array
    {
        $address = [
            'street_number' => null,
            'street_name' => null,
            'street_type' => null,
        ];

        if (! blank($this->type)) {
            switch (true) {
                case optional($this->type)->isDXBox(): $address = optional($this->DXBox)->toNodifi(); break;
                case optional($this->type)->isNonStandard(): $address = optional($this->nonStandard)->toNodifi(); break;
                case optional($this->type)->isPOBoxOrBag(): $address = optional($this->POBox)->toNodifi(); break;
                case optional($this->type)->isStandard(): $address = optional($this->standard)->toNodifi(); break;
            }
        }

        return array_merge($address, [
            'suburb' => $this->suburb,
            'state' => optional($this->australianState)->toNodifi(),
            'country' => optional($this->country)->toNodifi(),
            'postcode' => $this->australianPostCode,
        ]);
    }
}
