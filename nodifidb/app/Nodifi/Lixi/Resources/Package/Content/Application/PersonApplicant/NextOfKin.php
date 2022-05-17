<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\KinRelationship;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NextOfKin extends FlexibleDataTransferObject
{
    public ?string $x_Person;

    public ?KinRelationship $kinRelationship;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'kinRelationship' => KinRelationship::tryFrom(data_get($parameters, 'kinRelationship')),
        ]));
    }
}
