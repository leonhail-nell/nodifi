<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Address;
use App\Nodifi\Lixi\Concerns\AssociatesOwnership;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Types\Address as AddressType;
use Illuminate\Support\Arr;

class AssociateAddresses extends LixiAction
{
    use AssociatesOwnership;

    public function execute(): void
    {
        collect($this->getPackage()->application()->address)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (AddressType $object) {
                $this->setFamResource(
                    $object->identifier(),
                    ($this->getApplication()->addresses()->save(
                        Address::make()->forceFill($this->prepareResource($object))
                    ))->getKey(),
                );
            });
    }

    private function prepareResource(LixiDataTransferObject $object): array
    {
        return tap($object->toNodifi(), function (array &$data) {
            if ($addressId = Arr::pull($data, 'address_id')) {
                Arr::set($data, 'address_id', $this->getFamResource($addressId));
            }
        });
    }
}
