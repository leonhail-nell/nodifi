<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EstimatedValue extends FlexibleDataTransferObject
{
    public ?float $value;

    public ?float $balloonRVAmount;

    public ?string $balloonRVInputPattern;

    public ?string $estimateBasis;

    public ?string $estimateMethodology;
}
