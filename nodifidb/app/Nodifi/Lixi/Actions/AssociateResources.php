<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\Concerns\AssociatesPeople;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\IdentifiesOwnership;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use Illuminate\Support\Arr;

class AssociateResources extends LixiAction
{
    use AssociatesPeople;

    public function execute(): void
    {
        foreach ([
            ['address', 'addresses'],
            ['companyApplicant', 'businesses'],
        ] as $resource) {
            $this->associateResources(...$resource);
        }
    }

    protected function associateResources(string $property, string $resource): self
    {
        collect(data_get($this->getPackage()->application(), $property))
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (LixiDataTransferObject $object) use ($resource) {
                $this->setFamResource(
                    $object->identifier(),
                    ($record = $this->getApplication()->{$resource}()->create(
                        Resources::getModel($resource)->forceFill($this->prepareResource($object))->toArray()
                    ))->getKey(),
                );

                if ($object instanceof IdentifiesOwnership) {
                    $this->associatePeople($object->ownership(), $record);
                }
            });

        return $this;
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
