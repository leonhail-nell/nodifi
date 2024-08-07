<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Encumbrance;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\EncumbranceInFavourOfCapacity;
use App\Nodifi\Lixi\LixiDataTransferObject;

class InFavourOf extends LixiDataTransferObject
{
    use Sequenced;

    public ?EncumbranceInFavourOfCapacity $capacity;

    public ?string $name;

    public ?string $otherDetails;

    public ?string $x_InFavourOf;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'capacity' => EncumbranceInFavourOfCapacity::tryFrom(data_get($parameters, 'capacity')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_InFavourOf',
        ];
    }
}
