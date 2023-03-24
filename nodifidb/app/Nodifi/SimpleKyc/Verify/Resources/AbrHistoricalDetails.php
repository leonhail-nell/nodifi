<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AbrHistoricalDetails extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Value[] */
    public array $entityName;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Value[] */
    public array $abnStatus;

    public string $entityType;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Value[] */
    public array $gst;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Value[] */
    public array $mainBusinessLocation;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Value[] */
    public array $businessName;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Name[] */
    public array $tradingName;
}
