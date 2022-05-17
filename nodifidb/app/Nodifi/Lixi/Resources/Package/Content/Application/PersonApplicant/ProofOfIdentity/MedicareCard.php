<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity;

use App\Nodifi\Lixi\Enum\MedicareCardColour;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MedicareCard extends FlexibleDataTransferObject
{
    public ?MedicareCardColour $colour;

    public ?int $individualReferenceNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'colour' => MedicareCardColour::tryFrom(data_get($parameters, 'colour')),
        ]));
    }
}
