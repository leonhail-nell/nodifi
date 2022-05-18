<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails;

use App\Nodifi\Lixi\Enum\FrequencyShort;
use App\Nodifi\Lixi\Enum\Importance;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\PrincipalAndInterest\Reason;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PrincipalAndInterest extends FlexibleDataTransferObject
{
    public ?Importance $importance;

    public ?Reason $reason;

    public ?FrequencyShort $repaymentFrequency;

    public ?YesNo $risksExplained;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'importance' => Importance::tryFrom(data_get($parameters, 'importance')),
            'repaymentFrequency' => FrequencyShort::tryFrom(data_get($parameters, 'repaymentFrequency')),
            'risksExplained' => YesNo::tryFrom(data_get($parameters, 'risksExplained')),
        ]));
    }
}
