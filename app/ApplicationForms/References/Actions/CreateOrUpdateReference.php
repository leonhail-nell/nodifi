<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Actions;

use App\Data\Applications\AddressData;
use App\Enums\YesNo;
use App\Exceptions\ApplicationException;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Relationship;

class CreateOrUpdateReference
{
    public function __invoke(
        Application $application,
        Kinds\Reference $kind,
        ?Relationship $relationship = null,
        ?string $name = null,
        ?string $businessName = null,
        ?string $phone = null,
        ?string $email = null,
        ?AddressData $address = null,
        ?Reference $reference = null,
    ): Reference {
        throw_unless(
            is_null($reference) || $reference->application?->is($application),
            ApplicationException::referenceNotAssociated($application)
        );

        if ($reference) {
            $reference->update([
                'is_business' => YesNo::fromBooleanValue($this->isBusiness($relationship))->value,
                'kind_id' => $kind->value,
                'relationship' => (string) $relationship,
                'name' => $name,
                'business_name' => $businessName,
                'email' => $email,
                'phone' => $phone,
            ]);

            $reference->address()->update([
                'street_number' => $address->streetNumber,
                'street_name' => $address->streetName,
                'street_type' => $address->streetType,
                'suburb' => $address->suburb,
                'state' => $address->state,
                'postcode' => $address->postcode,
                'country' => $address->country,
            ]);

            return $reference;
        }

        return tap(Reference::make([
            'is_business' => YesNo::fromBooleanValue($this->isBusiness($relationship))->value,
            'kind_id' => $kind->value,
            'relationship' => (string) $relationship,
            'name' => $name,
            'business_name' => $businessName,
            'email' => $email,
            'phone' => $phone,
        ]), function (Reference $reference) use ($application, $address) {
            $application->references()->save($reference);

            $reference->address()->associate(Address::create([
                'street_number' => $address->streetNumber,
                'street_name' => $address->streetName,
                'street_type' => $address->streetType,
                'suburb' => $address->suburb,
                'state' => $address->state,
                'postcode' => $address->postcode,
                'country' => $address->country,
            ]))->save();
        });
    }

    private function isBusiness(?Relationship $relationship)
    {
        return in_array($relationship, [
            Relationship::landlordReAgent(),
            Relationship::accountant(),
            Relationship::trade(),
        ]);
    }
}
