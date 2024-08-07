<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\LixiDataTransferObject;

class AdditionalCitizenship extends LixiDataTransferObject
{
    use Sequenced;

    public ?CountryCode $countryOfCitizenship;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'countryOfCitizenship' => CountryCode::tryFrom(data_get($parameters, 'countryOfCitizenship')),
        ]));
    }
}
