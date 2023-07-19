<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Applicant extends DataTransferObject
{
    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray())), 'snake');
    }
}
