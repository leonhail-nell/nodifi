<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis\Result;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CustomerTransactionAnalysis extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?DateTimeImmutable $endDate;

    public ?DateTimeImmutable $startDate;

    public ?Result $result;

    public ?string $analysisID;

    public ?string $dataAggregator;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis\CategorySet[]|null */
    public ?array $categorySet;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis\Transaction[]|null */
    public ?array $transaction;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
