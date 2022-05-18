<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Encumbrance;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\EncumbranceInFavourOfCapacity;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InFavourOf extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?EncumbranceInFavourOfCapacity $capacity;

    public ?string $name;

    public ?string $x_InFavourOf;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'capacity' => EncumbranceInFavourOfCapacity::tryFrom(data_get($parameters, 'capacity')),
        ]));
    }
}
