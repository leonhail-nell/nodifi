<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\FundsAccessTypeDetails\Redraw;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Reason extends FlexibleDataTransferObject
{
    public ?string $description;

    public ?YesNo $flexibilityToAccessPrepaidFundsIfNeeded;

    public ?YesNo $other;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'flexibilityToAccessPrepaidFundsIfNeeded' => YesNo::tryFrom(data_get($parameters, 'flexibilityToAccessPrepaidFundsIfNeeded')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
        ]));
    }
}
