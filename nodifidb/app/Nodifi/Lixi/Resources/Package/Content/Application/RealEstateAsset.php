<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\EstimatedValue;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RealEstateAsset extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $primaryPurpose;

    public string $transaction;

    public EstimatedValue $estimatedValue;

    /** @var \App\Nodifi\Lixi\Resources\RentalIncome[]|null */
    public $rentalIncome;
}
