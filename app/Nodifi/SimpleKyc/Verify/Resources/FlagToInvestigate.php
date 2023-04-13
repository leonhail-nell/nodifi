<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Verify\Enums\FlagColour;
use App\Nodifi\SimpleKyc\Verify\Enums\FlagDescriptor;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FlagToInvestigate extends FlexibleDataTransferObject
{
    public FlagColour $colour;

    public string $name;

    public string $flagDetail;

    public FlagDescriptor $descriptor;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'colour' => FlagColour::from(data_get($parameters, 'colour')),
            'descriptor' => FlagDescriptor::from(data_get($parameters, 'descriptor')),
        ] + $parameters);
    }
}
