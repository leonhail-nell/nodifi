<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\InterestRateTypeDetails\VariableRate;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Reason extends LixiDataTransferObject
{
    public ?string $description;

    public ?YesNo $flexibility;

    public ?YesNo $other;

    public ?YesNo $potentialRateDecreases;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'flexibility' => YesNo::tryFrom(data_get($parameters, 'flexibility')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
            'potentialRateDecreases' => YesNo::tryFrom(data_get($parameters, 'potentialRateDecreases')),
        ]));
    }
}
