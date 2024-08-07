<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\RuralType;
use App\Nodifi\Lixi\Enum\RuralUsage;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Rural extends LixiDataTransferObject
{
    public ?int $numberOfBuildings;

    public ?string $otherRuralDetails;

    public ?RuralType $type;

    public ?RuralUsage $usage;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => RuralType::tryFrom(data_get($parameters, 'type')),
            'usage' => RuralUsage::tryFrom(data_get($parameters, 'usage')),
        ]));
    }
}
