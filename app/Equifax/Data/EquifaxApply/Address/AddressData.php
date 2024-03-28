<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply\Address;

use App\Equifax\Data\Address\AddressData as BaseAddressData;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class AddressData extends BaseAddressData
{
}
