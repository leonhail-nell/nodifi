<?php

namespace App\Nodifi\Lixi\Concerns;

trait IdentifiesAddress
{
    private function identifyAddress(?string $addressId): ?string
    {
        if (! $addressId) {
            return null;
        }

        /** @var \App\Nodifi\Lixi\Resources\Types\Address\AddressDetails|null $address */
        if (! $address = $this->getPackage()->resource($addressId)) {
            return null;
        }

        if (! $address->isValid()) {
            return null;
        }

        return $address->uniqueID;
    }
}
