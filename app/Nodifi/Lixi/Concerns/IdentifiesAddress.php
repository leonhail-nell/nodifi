<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Concerns;

trait IdentifiesAddress
{
    private function identifyAddress(?string $addressId): ?string
    {
        if (! $addressId) {
            return null;
        }

        /** @var (\App\Nodifi\Lixi\Resources\Types\Address\AddressDetails&\App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable)|null */
        $address = $this->getPackage()->resource($addressId);

        if (is_null($address)) {
            return null;
        }

        if (! $address->isValid()) {
            return null;
        }

        return $address->identifier();
    }
}
