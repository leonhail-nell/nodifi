<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\YesNo;

class BenefitToApplicants extends LixiDataTransferObject
{
    public ?YesNo $allApplicantsBenefit;

    public ?string $benefitEnquiries;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'allApplicantsBenefit' => YesNo::tryFrom(data_get($parameters, 'allApplicantsBenefit')),
        ]));
    }
}
