<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\CountryCode;
use App\Nodifi\Lixi\LixiDataTransferObject;

class AdditionalForeignResidency extends LixiDataTransferObject
{
    use Sequenced;

    public ?CountryCode $countryOfResidence;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'countryOfResidence' => CountryCode::tryFrom(data_get($parameters, 'countryOfResidence')),
        ]));
    }
}
