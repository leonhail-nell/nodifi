<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ConcessionCardType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ConcessionCard extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?ConcessionCardType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => ConcessionCardType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
