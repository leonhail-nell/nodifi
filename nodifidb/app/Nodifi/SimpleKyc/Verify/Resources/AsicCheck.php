<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AsicCheck extends FlexibleDataTransferObject
{
    public string $dataSet;

    public string $result;
}
