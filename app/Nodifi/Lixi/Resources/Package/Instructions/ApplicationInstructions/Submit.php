<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions;

use App\Nodifi\Lixi\Enum\AssessmentTypeApplicationInstructions;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Submit extends FlexibleDataTransferObject
{
    public ?AssessmentTypeApplicationInstructions $assessmentType;

    public ?YesNo $isAccountVariation;

    public ?YesNo $isPricingRequest;

    public ?YesNo $isResubmission;

    public ?YesNo $isSubmissionDocuments;

    public ?YesNo $isSupportingDocuments;

    /** @var \App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Submit\Condition[]|null */
    public ?array $condition;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'assessmentType' => AssessmentTypeApplicationInstructions::tryFrom(data_get($parameters, 'assessmentType')),
            'isAccountVariation' => YesNo::tryFrom(data_get($parameters, 'isAccountVariation')),
            'isPricingRequest' => YesNo::tryFrom(data_get($parameters, 'isPricingRequest')),
            'isResubmission' => YesNo::tryFrom(data_get($parameters, 'isResubmission')),
            'isSubmissionDocuments' => YesNo::tryFrom(data_get($parameters, 'isSubmissionDocuments')),
            'isSupportingDocuments' => YesNo::tryFrom(data_get($parameters, 'isSupportingDocuments')),
        ]));
    }
}
