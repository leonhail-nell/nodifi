<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\FutureRentalIncome;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\PropertyPartType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PropertyPart extends LixiDataTransferObject
{
    use Sequenced;

    public ?PropertyPartType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => PropertyPartType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
