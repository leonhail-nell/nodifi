<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Enum\SupplierType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContractDetails extends FlexibleDataTransferObject
{
    public ?string $x_Vendor;

    public ?float $contractPriceAmount;

    public ?float $depositAmount;

    public ?Polar $registeredForGST;

    public ?SupplierType $supplierType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'registeredForGST' => Polar::tryFrom(data_get($parameters, 'registeredForGST')),
            'supplierType' => SupplierType::tryFrom(data_get($parameters, 'supplierType')),
        ]));
    }
}
