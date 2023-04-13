<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SearchMatch extends FlexibleDataTransferObject
{
    public float $matchRank;

    public string $entityName;

    public string $entityType;

    public string $bn;

    public string $cn;

    public string $searchId;

    public TypeValue $status;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'matchRank' => (float) data_get($parameters, 'matchRank', 0),
        ] + $parameters);
    }
}
