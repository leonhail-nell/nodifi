<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails;

use App\Nodifi\Lixi\Enum\Importance;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\LineOfCredit\Reason;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\LineOfCredit\RepaymentPlan;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LineOfCredit extends FlexibleDataTransferObject
{
    public ?Importance $importance;

    public ?Reason $reason;

    public ?RepaymentPlan $repaymentPlan;

    public ?YesNo $risksExplained;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'importance' => Importance::tryFrom(data_get($parameters, 'importance')),
            'risksExplained' => YesNo::tryFrom(data_get($parameters, 'risksExplained')),
        ]));
    }
}
