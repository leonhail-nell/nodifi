<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Enum\LevelOfGovernment;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PublicAuthorityOwed extends LixiDataTransferObject
{
    public ?string $authorityName;

    public ?LevelOfGovernment $levelOfGovernment;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'levelOfGovernment' => LevelOfGovernment::tryFrom(data_get($parameters, 'levelOfGovernment')),
        ]));
    }
}
