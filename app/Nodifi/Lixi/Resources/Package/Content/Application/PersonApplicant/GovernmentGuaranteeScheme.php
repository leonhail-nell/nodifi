<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class GovernmentGuaranteeScheme extends LixiDataTransferObject
{
    public ?YesNo $eligibility;

    public ?string $identifier;

    public ?string $name;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'eligibility' => YesNo::tryFrom(data_get($parameters, 'eligibility')),
        ]));
    }
}
