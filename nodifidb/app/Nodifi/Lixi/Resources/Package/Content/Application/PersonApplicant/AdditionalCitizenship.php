<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\CountryCode;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AdditionalCitizenship extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?CountryCode $countryOfCitizenship;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'countryOfCitizenship' => CountryCode::tryFrom(data_get($parameters, 'countryOfCitizenship')),
        ]));
    }
}
