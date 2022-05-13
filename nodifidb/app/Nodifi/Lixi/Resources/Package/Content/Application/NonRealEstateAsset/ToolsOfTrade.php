<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\ToolsOfTradeType;

class ToolsOfTrade extends Asset
{
    public ?ToolsOfTradeType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => ToolsOfTradeType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
