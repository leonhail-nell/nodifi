<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\EstimateBasisRealEstateAsset;
use App\Nodifi\Lixi\Enum\EstimateMethodology;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class EstimatedValues extends LixiDataTransferObject
{
    use ParsesDates;

    public ?EstimateBasisRealEstateAsset $estimateBasis;

    /** @var float|int|null */
    public $estimatedCGTLiability;

    public ?EstimateMethodology $estimateMethodology;

    /** @var float|int|null */
    public $value;

    public ?CarbonInterface $valuedDate;

    public ?string $x_Valuer;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'estimateBasis' => EstimateBasisRealEstateAsset::tryFrom(data_get($parameters, 'estimateBasis')),
            'estimateMethodology' => EstimateMethodology::tryFrom(data_get($parameters, 'estimateMethodology')),
            'valuedDate' => $this->parseDate(data_get($parameters, 'valuedDate')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Valuer',
        ];
    }
}
