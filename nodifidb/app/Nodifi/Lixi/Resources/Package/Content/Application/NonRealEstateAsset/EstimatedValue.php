<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\BalloonRVInputPattern;
use App\Nodifi\Lixi\Enum\EstimateBasisNonRealEstateAsset;
use App\Nodifi\Lixi\Enum\TaxDepreciationMethod;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EstimatedValue extends FlexibleDataTransferObject
{
    public ?BalloonRVInputPattern $balloonRVInputPattern;

    public ?EstimateBasisNonRealEstateAsset $estimateBasis;

    public ?TaxDepreciationMethod $taxDepreciationMethod;

    public ?float $balloonRVAmount;

    public ?float $balloonRVPercent;

    public ?float $estimatedCGTLiability;

    public ?float $minimumResidualValue;

    public ?float $taxDepreciationRate;

    public ?float $value;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'balloonRVInputPattern' => BalloonRVInputPattern::tryFrom(data_get($parameters, 'balloonRVInputPattern')),
            'estimateBasis' => EstimateBasisNonRealEstateAsset::tryFrom(data_get($parameters, 'estimateBasis')),
            'taxDepreciationMethod' => TaxDepreciationMethod::tryFrom(data_get($parameters, 'taxDepreciationMethod')),
        ]));
    }
}
