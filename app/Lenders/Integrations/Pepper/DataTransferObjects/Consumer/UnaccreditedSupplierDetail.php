<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;

final class UnaccreditedSupplierDetail extends DataTransferObject
{
    public string $abn;

    public string $supplierName;
}
