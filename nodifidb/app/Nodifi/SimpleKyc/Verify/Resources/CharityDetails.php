<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CharityDetails extends FlexibleDataTransferObject
{
    public string $acncRegistration;

    public string $deductibleGiftRecipientStatus;
}
