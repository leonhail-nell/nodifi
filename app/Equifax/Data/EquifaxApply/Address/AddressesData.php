<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply\Address;

use App\Equifax\Data\Address\AddressesData as BaseAddressesData;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class AddressesData extends BaseAddressesData
{
    public static function fromRequest(EquifaxApplyFormRequest $request): static
    {
        return new static(
            address: AddressData::collection(array_filter([
                $request->currentAddress,
                $request->previousAddress,
            ])),
        );
    }
}
