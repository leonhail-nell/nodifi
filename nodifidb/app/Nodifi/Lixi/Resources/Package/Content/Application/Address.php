<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AddressType;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\Enum\DataSource;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Address\DeliveryPoint;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Address\DXBox;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Address\NonStandard;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Address\POBox;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Address\Standard;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Address extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    public ?string $australianPostCode;

    public ?AuState $australianState;

    public ?string $city;

    public ?CountryCode $country;

    public ?DataSource $dataSource;

    public ?string $GNAF_ID;

    public ?string $LGAName;

    public ?float $latitude;

    public ?float $longitude;

    public ?string $overseasPostCode;

    public ?string $overseasSate;

    public ?string $suburb;

    public ?Polar $TBAAddress;

    public ?AddressType $type;

    public ?DXBox $DXBox;

    public ?DeliveryPoint $deliveryPoint;

    public ?NonStandard $nonStandard;

    public ?POBox $POBox;

    public ?Standard $standard;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'australianState' => AuState::tryFrom(data_get($parameters, 'australianState')),
            'country' => CountryCode::tryFrom(data_get($parameters, 'country')),
            'dataSource' => DataSource::tryFrom(data_get($parameters, 'dataSource')),
            'TBAAddress' => Polar::tryFrom(data_get($parameters, 'TBAAddress')),
            'type' => AddressType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function formatted(): string
    {
        $result = '';

        if ($this->type) {
            if ($this->type->isStandard() && ! is_null($this->standard)) {
                $result .= $this->standard->formatted();
            } elseif ($this->type->isNonStandard() && ! is_null($this->nonStandard)) {
                $result .= $this->nonStandard->formatted();
            } elseif ($this->type->isPoBoxOrBag() && ! is_null($this->POBox)) {
                $result .= $this->POBox->formatted();
            } elseif ($this->type->isDxBox() && ! is_null($this->DXBox)) {
                $result .= $this->DXBox->formatted();
            }
        }

        if (! $this->type || ! $this->type->isNonStandard()) {
            $result .= vsprintf(' %s %s %s %s', [
                $this->suburb,
                $this->australianState,
                $this->australianPostCode,
                $this->country,
            ]);
        }

        return trim($result);
    }
}
