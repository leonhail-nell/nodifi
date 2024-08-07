<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\FixedAndVariableRate;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\FixedRate;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\VariableRate;

class InterestRateTypeDetails extends LixiDataTransferObject
{
    public ?FixedAndVariableRate $fixedAndVariableRate;

    public ?FixedRate $fixedRate;

    public ?VariableRate $variableRate;
}
