<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\Enum\LevelType;
use App\Nodifi\Lixi\Enum\StreetSuffix;
use App\Nodifi\Lixi\Enum\StreetType;
use App\Nodifi\Lixi\Enum\UnitType;

class Standard extends AddressDetails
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
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'levelType' => LevelType::tryFrom(data_get($parameters, 'levelType')),
            'streetSuffix' => StreetSuffix::tryFrom(data_get($parameters, 'streetSuffix')),
            'streetType' => StreetType::tryFrom(data_get($parameters, 'streetType')),
            'unitType' => UnitType::tryFrom(data_get($parameters, 'unitType')),
        ]));
    }

    public function formatted(): ?string
    {
        $result = '';

        if (! blank($this->buildingName)) {
            $result .= $this->buildingName."\n";
        }

        if (! blank($this->lotSection)) {
            $result .= $this->lotSection."\n";
        }

        $result .= $this->level();
        $result .= $this->unit();
        $result .= $this->streetNumber();
        $result .= $this->streetName();

        return ! blank($result) ? $result : null;
    }

    public function level(): ?string
    {
        $result = '';

        if (! blank($this->levelType)) {
            $result .= $this->levelType->toNodifi();
        }

        if (! blank($this->level)) {
            $result .= $this->level."\n";
        }

        return ! blank($result) ? $result : null;
    }

    public function unit(): ?string
    {
        $result = '';

        if (! blank($this->unit)) {
            if (! blank($this->unitType)) {
                $result .= "{$this->unitType->toNodifi()} ";
            }

            $result .= "{$this->unit}";

            if (! blank($this->toUnitNumber)) {
                $result .= " - {$this->toUnitNumber}";
            }

            $result .= ', ';
        }

        return ! blank($result) ? $result : null;
    }

    public function streetNumber(): ?string
    {
        $result = $this->level();
        $result .= $this->unit();
        $result .= $this->streetNumber;

        if (! blank($this->toStreetNumber)) {
            $result .= " - {$this->toStreetNumber}";
        }

        return ! blank($result) ? $result : null;
    }

    public function streetType(): ?string
    {
        $result = '';

        if (! blank($this->streetType)) {
            $result .= $this->streetType->toNodifi();
        }

        if (! blank($this->streetSuffix)) {
            $result .= " {$this->streetSuffix->toNodifi()}";
        }

        return ! blank($result) ? $result : null;
    }

    public function toNodifi(): array
    {
        return [
            'street_number' => $this->streetNumber(),
            'street_name' => $this->streetName,
            'street_type' => $this->streetType(),
        ];
    }

    public function isValid(): bool
    {
        return ! blank($this->streetNumber)
            && ! blank($this->streetName)
            && ! blank($this->streetType);
    }

    private function streetName(): ?string
    {
        $result = '';

        if (! blank($this->streetName)) {
            $result .= $this->streetName;
        }

        if (! blank($this->streetType)) {
            $result .= " {$this->streetType()}";
        }

        return ! blank($result) ? $result : null;
    }
}
