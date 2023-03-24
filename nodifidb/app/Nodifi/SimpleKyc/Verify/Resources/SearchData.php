<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SearchData extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\SearchMatch[] */
    public array $matches;
}
