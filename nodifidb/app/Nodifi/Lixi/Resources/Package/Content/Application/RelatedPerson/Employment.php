<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;

use App\Nodifi\Lixi\Enum\AnzscoOccupationCode;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Employment extends FlexibleDataTransferObject
{
    public ?AnzscoOccupationCode $ANZSCOOccupationCode;

    public ?string $occupation;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'ANZSCOOccupationCode' => AnzscoOccupationCode::tryFrom(data_get($parameters, 'ANZSCOOccupationCode')),
        ]));
    }
}
