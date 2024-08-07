<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\ResponsibleLending;

class FutureCircumstances extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\FutureCircumstances\Applicant[]|null */
    public ?array $applicant;

    public ?ResponsibleLending $responsibleLending;
}
