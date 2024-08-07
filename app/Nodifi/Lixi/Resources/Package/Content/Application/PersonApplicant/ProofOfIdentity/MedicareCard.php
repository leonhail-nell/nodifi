<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity;

use App\Nodifi\Lixi\Enum\MedicareCardColour;
use App\Nodifi\Lixi\LixiDataTransferObject;

class MedicareCard extends LixiDataTransferObject
{
    public ?MedicareCardColour $colour;

    public ?int $individualReferenceNumber;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'colour' => MedicareCardColour::tryFrom(data_get($parameters, 'colour')),
        ]));
    }
}
