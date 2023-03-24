<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\Concerns\Makeable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SearchApiResponse extends FlexibleDataTransferObject
{
    use Makeable;

    public bool $response;

    public string $message;

    public string $responseCode;

    public SearchData $data;
}
