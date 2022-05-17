<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ChangeLoanTerm extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $actionDate;

    public ?int $newFixedLoanTerm;

    public ?int $newTotalLoanTerm;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'actionDate' => $this->parseDate(data_get($parameters, 'actionDate')),
        ]));
    }
}
