<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class DxBoxAddressType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $dxBox;

    public ?string $dxBoxProvider;

    public ?string $dxExchange;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
