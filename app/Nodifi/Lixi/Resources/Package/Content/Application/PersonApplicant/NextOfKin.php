<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\KinRelationship;
use App\Nodifi\Lixi\LixiDataTransferObject;

class NextOfKin extends LixiDataTransferObject
{
    public ?KinRelationship $kinRelationship;

    public ?string $x_Person;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'kinRelationship' => KinRelationship::tryFrom(data_get($parameters, 'kinRelationship')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Person',
        ];
    }
}
