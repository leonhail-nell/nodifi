<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MotorVehicle extends FlexibleDataTransferObject
{
    public ?string $condition;

    public ?string $make;

    public ?string $model;

    public ?string $year;

    public ?string $registrationNumber;
}
