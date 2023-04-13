<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Weblinks extends FlexibleDataTransferObject
{
    public string $tree;

    public string $report;
}
