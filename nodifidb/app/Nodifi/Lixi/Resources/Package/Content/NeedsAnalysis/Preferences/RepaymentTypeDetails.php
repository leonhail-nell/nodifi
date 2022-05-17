<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences;

use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\InterestInAdvance;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\InterestOnly;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\LineOfCredit;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\PrincipalAndInterest;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RepaymentTypeDetails extends FlexibleDataTransferObject
{
    public ?InterestInAdvance $interestInAdvance;

    public ?InterestOnly $interestOnly;

    public ?LineOfCredit $lineOfCredit;

    public ?PrincipalAndInterest $principalAndInterest;
}
