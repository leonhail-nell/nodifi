<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AggregatedTransactionsCategoryType;
use App\Nodifi\Lixi\Enum\TransactionType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Transaction extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    public ?AggregatedTransactionsCategoryType $category;

    public ?CarbonInterface $date;

    public ?string $description;

    public ?string $otherCategory;

    public ?string $otherCategoryCode;

    public ?string $partyToTransaction;

    /** @var float|int|null */
    public $runningBalance;

    public ?TransactionType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'category' => AggregatedTransactionsCategoryType::tryFrom(data_get($parameters, 'category')),
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'type' => TransactionType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
