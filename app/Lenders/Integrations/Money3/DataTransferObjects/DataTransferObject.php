<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\DataTransferObject as BaseDataTransferObject;

class DataTransferObject extends BaseDataTransferObject
{
    /**
     * Array of applicantIds from the Applicant object
     */
    protected static function setOwner(Collection $people): array
    {
        return $people->filter->isApplicant()->pluck('external_identifier')
            ->map(fn ($id) => '{'.$id.'}')
            ->toArray();
    }

    public function toArray(): array
    {
        return DataHelpers::removeEmptyItemsFromArray(
            parent::toArray()
        );
    }
}
