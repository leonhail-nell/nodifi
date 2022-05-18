<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Resources\Types\ResponsibleLending;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FutureCircumstances extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\FutureCircumstances\Applicant[]|null */
    public ?array $applicant;

    public ?ResponsibleLending $responsibleLending;
}
