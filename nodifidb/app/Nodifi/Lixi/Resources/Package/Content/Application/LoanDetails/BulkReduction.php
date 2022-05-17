<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BulkReduction extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $estimatedDate;

    public ?float $amount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'estimatedDate' => $this->parseDate(data_get($parameters, 'estimatedDate')),
        ]));
    }
}
