<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis\CategorySet;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AggregatedTransactionsCategoryType;
use App\Nodifi\Lixi\Enum\TransactionType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class AggregatedTransactions extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    /** @var float|int|null */
    public $amountOnMonthlyBasis;

    public ?AggregatedTransactionsCategoryType $category;

    public ?string $otherCategory;

    public ?string $otherCategoryCode;

    public ?TransactionType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'category' => AggregatedTransactionsCategoryType::tryFrom(data_get($parameters, 'category')),
            'type' => TransactionType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
