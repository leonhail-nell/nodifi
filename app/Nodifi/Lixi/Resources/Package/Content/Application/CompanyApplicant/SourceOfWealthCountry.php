<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\LixiDataTransferObject;

class SourceOfWealthCountry extends LixiDataTransferObject
{
    public ?CountryCode $country;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'country' => CountryCode::tryFrom(data_get($parameters, 'country')),
        ]));
    }
}
