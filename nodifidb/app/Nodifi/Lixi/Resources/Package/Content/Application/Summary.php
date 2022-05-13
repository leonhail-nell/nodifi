<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Applicants;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Summary extends FlexibleDataTransferObject
{
    public ?Applicants $applicants;

    /** @var \App\Nodifi\Lixi\Resources\Fee[]|null */
    public ?array $fee;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\ServiceabilityResults[]|null */
    public ?array $serviceabilityResults;
}
