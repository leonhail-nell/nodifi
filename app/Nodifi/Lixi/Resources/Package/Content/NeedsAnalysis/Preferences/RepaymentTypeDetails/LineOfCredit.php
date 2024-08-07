<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails;

use App\Nodifi\Lixi\Enum\Importance;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\LineOfCredit\Reason;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\LineOfCredit\RepaymentPlan;

class LineOfCredit extends LixiDataTransferObject
{
    public ?Importance $importance;

    public ?Reason $reason;

    public ?RepaymentPlan $repaymentPlan;

    public ?YesNo $risksExplained;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'importance' => Importance::tryFrom(data_get($parameters, 'importance')),
            'risksExplained' => YesNo::tryFrom(data_get($parameters, 'risksExplained')),
        ]));
    }
}
