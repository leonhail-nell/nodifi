<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Business extends LixiDataTransferObject
{
    public ?string $australianBIC;

    public ?string $customIndustryCode;

    public ?string $GICSCode;

    public ?string $industry;

    public ?string $industryCode;

    public ?string $mainBusinessActivity;
}
