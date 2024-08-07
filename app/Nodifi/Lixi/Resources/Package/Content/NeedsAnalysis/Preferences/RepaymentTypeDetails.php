<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\InterestInAdvance;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\InterestOnly;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\LineOfCredit;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\PrincipalAndInterest;

class RepaymentTypeDetails extends LixiDataTransferObject
{
    public ?InterestInAdvance $interestInAdvance;

    public ?InterestOnly $interestOnly;

    public ?LineOfCredit $lineOfCredit;

    public ?PrincipalAndInterest $principalAndInterest;
}
