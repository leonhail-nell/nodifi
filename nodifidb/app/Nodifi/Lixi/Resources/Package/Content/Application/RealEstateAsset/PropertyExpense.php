<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\Frequency;
use App\Nodifi\Lixi\Enum\PropertyExpenseCategory;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PropertyExpense extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?float $amount;

    public ?PropertyExpenseCategory $category;

    public ?Frequency $frequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'category' => PropertyExpenseCategory::tryFrom(data_get($parameters, 'category')),
            'frequency' => Frequency::tryFrom(data_get($parameters, 'frequency')),
        ]));
    }
}
