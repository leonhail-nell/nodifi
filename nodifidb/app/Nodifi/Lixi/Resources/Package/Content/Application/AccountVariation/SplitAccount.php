<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SplitAccount extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $actionDate;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\SplitAccount\Account[]|null */
    public ?array $account;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'actionDate' => $this->parseDate(data_get($parameters, 'actionDate')),
        ]));
    }
}
