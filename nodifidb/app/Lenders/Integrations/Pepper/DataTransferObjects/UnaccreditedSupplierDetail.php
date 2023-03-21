<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects;

final class UnaccreditedSupplierDetail extends DataTransferObject
{
    public string $abn;

    public string $supplierName;
}
