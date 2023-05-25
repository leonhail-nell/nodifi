<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class BranchType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $branchName;

    public ?int $BSB;

    public ?BranchAddressType $branchAddress;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
