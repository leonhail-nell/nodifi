<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\PricingDetails;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Overview extends FlexibleDataTransferObject
{
    public ?string $x_Solicitor;

    public ?string $linkedApplication;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\LinkedApplicationDetails[]|null */
    public ?array $linkedApplicationDetails;

    public ?PricingDetails $pricingDetails;
}
