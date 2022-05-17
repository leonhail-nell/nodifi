<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences;

use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\FixedAndVariableRate;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\FixedRate;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\VariableRate;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InterestRateTypeDetails extends FlexibleDataTransferObject
{
    public ?FixedAndVariableRate $fixedAndVariableRate;

    public ?FixedRate $fixedRate;

    public ?VariableRate $variableRate;
}
