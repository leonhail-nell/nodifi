<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\PropertyExpenseCategory;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PropertyExpense extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $amount;

    public ?PropertyExpenseCategory $category;

    public ?FrequencyFull $frequency;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'category' => PropertyExpenseCategory::tryFrom(data_get($parameters, 'category')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
        ]));
    }
}
