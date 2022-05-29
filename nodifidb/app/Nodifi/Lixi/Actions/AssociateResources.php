<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\LixiTraveler;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use Illuminate\Support\Arr;

class AssociateResources
{
    protected LixiTraveler $traveler;

    public function __invoke(LixiTraveler $traveler, callable $next)
    {
        $this->traveler = $traveler;

        foreach ([
            ['address', 'addresses'],
            ['personApplicant', 'people'],
            ['companyApplicant', 'businesses'],
            ['liability', 'liabilities'],
            ['nonRealEstateAsset', 'assets'],
            ['realEstateAsset', 'assets'],
        ] as $resource) {
            $this->associateResources(...$resource);
        }

        return $next($traveler);
    }

    protected function associateResources(string $property, string $resource): self
    {
        collect(data_get($this->traveler->getPackage()->application(), $property))
            ->reject(fn (UniquelyIdentifiable $r) => is_null($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->traveler->hasFamResource($r->identifier()))
            ->each(function (LixiDataTransferObject $object) use ($resource) {
                $data = $object->toNodifi();

                if ($addressId = Arr::pull($data, 'address_id')) {
                    Arr::set($data, 'address_id', $this->traveler->getFamResource($addressId));
                }

                $this->traveler->setFamResource(
                    $object->identifier(),
                    $this->traveler->getApplication()->{$resource}()->create(
                        Resources::getModel($resource)::make()->forceFill($data)->toArray()
                    )->getKey(),
                );
            });

        return $this;
    }
}
