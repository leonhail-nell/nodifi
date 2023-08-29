<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Westpac\Enum\Address\AddressPurposeType;
use App\Lenders\Integrations\Westpac\Enum\Address\BusinessPremisesStatus;
use Spatie\DataTransferObject\DataTransferObject;

class Address extends DataTransferObject implements BuildsFromAttributes
{
    public ?AddressPurposeType $addressType;

    public ?BusinessPremisesStatus $businessPremisesStatus;

    public static function fromAttribute(array $lender, array $parameters): DataTransferObject
    {
        return new static([
            'addressType' => AddressPurposeType::tryFrom($lender['addressType'] ?? ''),
            'businessPremisesStatus' => BusinessPremisesStatus::tryFrom($lender['businessPremisesStatus'] ?? ''),
        ]);
    }
}
