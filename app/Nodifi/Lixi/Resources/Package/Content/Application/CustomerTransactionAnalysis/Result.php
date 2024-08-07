<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Result extends LixiDataTransferObject
{
    public ?string $manualCheckDetails;

    public ?YesNo $referForManualCheck;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'referForManualCheck' => YesNo::tryFrom(data_get($parameters, 'referForManualCheck')),
        ]));
    }
}
