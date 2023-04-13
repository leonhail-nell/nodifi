<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CharityLeaders extends FlexibleDataTransferObject
{
    public string $name;

    public string $roles;

    public string $townSuburb;

    public string $stateProvince;

    public string $postcode;
}
