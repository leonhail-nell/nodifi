<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Business extends FlexibleDataTransferObject
{
    public ?string $GICSCode;

    public ?string $australianBIC;

    public ?string $customIndustryCode;

    public ?string $industry;

    public ?string $industryCode;

    public ?string $mainBusinessActivity;
}
