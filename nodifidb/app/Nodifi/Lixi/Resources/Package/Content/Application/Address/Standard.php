<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Address;

use App\Nodifi\Lixi\Enum\LevelType;
use App\Nodifi\Lixi\Enum\StreetSuffix;
use App\Nodifi\Lixi\Enum\StreetType;
use App\Nodifi\Lixi\Enum\UnitType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Standard extends FlexibleDataTransferObject
{
    public ?string $buildingName;

    public ?string $level;

    public ?LevelType $levelType;

    public ?string $lotSection;

    public ?string $streetName;

    public ?string $streetNumber;

    public ?StreetSuffix $streetSuffix;

    public ?StreetType $streetType;

    public ?string $toStreetNumber;

    public ?string $toUnitNumber;

    public ?string $unit;

    public ?UnitType $unitType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'levelType' => LevelType::tryFrom(data_get($parameters, 'levelType')),
            'streetSuffix' => StreetSuffix::tryFrom(data_get($parameters, 'streetSuffix')),
            'streetType' => StreetType::tryFrom(data_get($parameters, 'streetType')),
            'unitType' => UnitType::tryFrom(data_get($parameters, 'unitType')),
        ]));
    }

    public function formatted(): string
    {
        $result = '';

        if (! blank($this->buildingName)) {
            $result .= $this->buildingName.PHP_EOL;
        }

        if (! blank($this->lotSection)) {
            $result .= $this->lotSection.PHP_EOL;
        }

        if (! blank($this->levelType) || ! blank($this->level)) {
            $result .= trim("{$this->levelType->value} {$this->level}").PHP_EOL;
        }

        if (! blank($this->unit)) {
            if (! blank($this->unitType)) {
                $result .= "{$this->unitType} ";
            }

            $result .= "{$this->unit}";

            if (! blank($this->toUnitNumber)) {
                $result .= " - {$this->toUnitNumber}";
            }

            $result .= ', ';
        }

        $result .= " {$this->streetNumber}";

        if (! blank($this->toStreetNumber)) {
            $result .= " - {$this->toStreetNumber}";
        }

        $result .= " {$this->streetName} {$this->streetType}";

        if (! blank($this->streetSuffix)) {
            $result .= " {$this->streetSuffix} ";
        }

        return $result;
    }
}
