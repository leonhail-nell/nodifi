<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class DependentsType extends DataTransferObject
{
    public string $UniqueID;

    public ?int $numberOfDependents;

    public ?DependentListType $dependentList;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
