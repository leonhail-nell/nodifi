<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CharityHistory extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\PurposeHistory[] */
    public array $purposeHistory;

    public StatusHistory $registrationStatusHistory;

    public StatusHistory $enforcementActionHistory;
}
