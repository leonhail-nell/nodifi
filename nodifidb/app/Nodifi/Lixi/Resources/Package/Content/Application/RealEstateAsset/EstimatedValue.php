<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\EstimateBasisRealEstateAsset;
use App\Nodifi\Lixi\Enum\EstimateMethodology;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EstimatedValue extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?EstimateBasisRealEstateAsset $estimateBasis;

    public ?EstimateMethodology $estimateMethodology;

    /** @var float|int|null */
    public $estimatedCGTLiability;

    /** @var float|int|null */
    public $value;

    public ?DateTimeImmutable $valuedDate;

    public ?string $x_Valuer;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'estimateBasis' => EstimateBasisRealEstateAsset::tryFrom(data_get($parameters, 'estimateBasis')),
            'estimateMethodology' => EstimateMethodology::tryFrom(data_get($parameters, 'estimateMethodology')),
            'valuedDate' => $this->parseDate(data_get($parameters, 'valuedDate')),
        ]));
    }
}
