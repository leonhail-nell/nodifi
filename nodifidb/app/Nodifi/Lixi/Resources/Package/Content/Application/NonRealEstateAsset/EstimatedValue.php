<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\BalloonRVInputPattern;
use App\Nodifi\Lixi\Enum\EstimateBasisNonRealEstateAsset;
use App\Nodifi\Lixi\Enum\TaxDepreciationMethod;
use App\Nodifi\Lixi\LixiDataTransferObject;

class EstimatedValue extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $balloonRVAmount;

    public ?BalloonRVInputPattern $balloonRVInputPattern;

    /** @var float|int|null */
    public $balloonRVPercent;

    public ?EstimateBasisNonRealEstateAsset $estimateBasis;

    /** @var float|int|null */
    public $estimatedCGTLiability;

    /** @var float|int|null */
    public $minimumResidualValue;

    public ?TaxDepreciationMethod $taxDepreciationMethod;

    /** @var float|int|null */
    public $taxDepreciationRate;

    /** @var float|int|null */
    public $value;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'balloonRVInputPattern' => BalloonRVInputPattern::tryFrom(data_get($parameters, 'balloonRVInputPattern')),
            'estimateBasis' => EstimateBasisNonRealEstateAsset::tryFrom(data_get($parameters, 'estimateBasis')),
            'taxDepreciationMethod' => TaxDepreciationMethod::tryFrom(data_get($parameters, 'taxDepreciationMethod')),
        ]));
    }
}
