<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Illuminate\Support\Carbon;

class SplitAccount extends LixiDataTransferObject
{
    use ParsesDates;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\SplitAccount\Account[]|null */
    public ?array $account;

    public ?Carbon $actionDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'actionDate' => $this->parseDate(data_get($parameters, 'actionDate')),
        ]));
    }
}
