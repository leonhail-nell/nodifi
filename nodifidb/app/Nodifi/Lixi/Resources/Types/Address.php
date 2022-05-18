<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AddressType;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\DataSource;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\Address\DXBox;
use App\Nodifi\Lixi\Resources\Types\Address\DeliveryPoint;
use App\Nodifi\Lixi\Resources\Types\Address\NonStandard;
use App\Nodifi\Lixi\Resources\Types\Address\POBox;
use App\Nodifi\Lixi\Resources\Types\Address\Standard;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Address extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $latitude;

    /** @var float|int|null */
    public $longitude;

    public ?AddressType $type;

    public ?AuState $australianState;

    public ?CountryCode $country;

    public ?DXBox $DXBox;

    public ?DataSource $dataSource;

    public ?DeliveryPoint $deliveryPoint;

    public ?NonStandard $nonStandard;

    public ?POBox $POBox;

    public ?Standard $standard;

    public ?YesNo $TBAAddress;

    public ?string $GNAF_ID;

    public ?string $LGAName;

    public ?string $australianPostCode;

    public ?string $city;

    public ?string $overseasPostCode;

    public ?string $overseasState;

    public ?string $suburb;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'TBAAddress' => YesNo::tryFrom(data_get($parameters, 'TBAAddress')),
            'australianState' => AuState::tryFrom(data_get($parameters, 'australianState')),
            'country' => CountryCode::tryFrom(data_get($parameters, 'country')),
            'dataSource' => DataSource::tryFrom(data_get($parameters, 'dataSource')),
            'type' => AddressType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
