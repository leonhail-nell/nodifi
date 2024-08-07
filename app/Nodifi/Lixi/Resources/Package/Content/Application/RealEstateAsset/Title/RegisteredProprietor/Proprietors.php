<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\RegisteredProprietor;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Proprietors extends LixiDataTransferObject
{
    public ?string $name;

    public ?string $otherDetails;

    public ?string $x_RegisteredProprietor;

    public function references(): array
    {
        return [
            'x_RegisteredProprietor',
        ];
    }
}
