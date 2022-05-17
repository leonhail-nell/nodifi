<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BenefitToApplicants extends FlexibleDataTransferObject
{
    public ?YesNo $allApplicantsBenefit;

    public ?string $benefitEnquiries;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'allApplicantsBenefit' => YesNo::tryFrom(data_get($parameters, 'allApplicantsBenefit')),
        ]));
    }
}
