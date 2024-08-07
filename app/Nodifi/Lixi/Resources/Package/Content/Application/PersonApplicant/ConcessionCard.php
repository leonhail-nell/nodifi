<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ConcessionCardType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ConcessionCard extends LixiDataTransferObject
{
    use Sequenced;

    public ?ConcessionCardType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => ConcessionCardType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
