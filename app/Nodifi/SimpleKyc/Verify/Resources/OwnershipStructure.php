<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OwnershipStructure extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\IssuedCapital[] */
    public array $issuedCapital;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Shareholder[] */
    public array $shareholders;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Shareholder[] */
    public array $partner;
}
