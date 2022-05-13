<?php

namespace App\Nodifi\Lixi\Resources\Package;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CreditAssessment extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\CreditAssessment\DecisionScore[]|null */
    public ?array $decisionScore;

    /** @var \App\Nodifi\Lixi\Resources\Package\CreditAssessment\Report[]|null */
    public ?array $report;
}
