<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails;

use App\Nodifi\Lixi\Enum\Importance;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\VariableRate\Reason;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class VariableRate extends FlexibleDataTransferObject
{
    public ?Importance $importance;

    public ?Reason $reason;

    public ?YesNo $risksExplained;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'importance' => Importance::tryFrom(data_get($parameters, 'importance')),
            'risksExplained' => YesNo::tryFrom(data_get($parameters, 'risksExplained')),
        ]));
    }
}
