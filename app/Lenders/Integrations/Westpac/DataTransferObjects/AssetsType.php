<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class AssetsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\AssetType[]|null */
    public ?array $asset;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
