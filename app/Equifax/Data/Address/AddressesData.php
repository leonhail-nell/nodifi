<?php

declare(strict_types=1);

namespace App\Equifax\Data\Address;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\WithoutValidation;
use Spatie\LaravelData\DataCollection;

class AddressesData extends Data
{
    public function __construct(
        #[WithoutValidation]
        #[DataCollectionOf(AddressData::class)]
        public DataCollection $address,
    ) {
    }
}
