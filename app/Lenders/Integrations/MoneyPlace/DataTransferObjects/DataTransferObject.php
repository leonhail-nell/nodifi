<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use Spatie\DataTransferObject\DataTransferObject as BaseDataTransferObject;

class DataTransferObject extends BaseDataTransferObject
{
    public function toArray(): array
    {
        return DataHelpers::removeEmptyItemsFromArray(
            parent::toArray()
        );
    }
}
