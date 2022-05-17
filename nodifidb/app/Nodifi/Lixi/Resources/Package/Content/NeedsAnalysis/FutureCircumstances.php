<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Resources\Types\ResponsibleLending;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FutureCircumstances extends FlexibleDataTransferObject
{
    public ?ResponsibleLending $responsibleLending;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\FutureCircumstances\Applicant[]|null */
    public ?array $applicant;
}
