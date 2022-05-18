<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Result extends FlexibleDataTransferObject
{
    public ?string $manualCheckDetails;

    public ?YesNo $referForManualCheck;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'referForManualCheck' => YesNo::tryFrom(data_get($parameters, 'referForManualCheck')),
        ]));
    }
}
