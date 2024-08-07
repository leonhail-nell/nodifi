<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PercentOwned;

use App\Nodifi\Lixi\Enum\ApplicantType;
use App\Nodifi\Lixi\Resources\Types\PercentOwned\Owner as PercentOwnedOwner;

class Owner extends PercentOwnedOwner
{
    public ?ApplicantType $ownerType;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ownerType' => ApplicantType::tryFrom(data_get($parameters, 'ownerType')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Party',
        ];
    }
}
