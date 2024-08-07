<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Contracts;

interface ResidentialAddress extends Nodifiable
{
    public function residentialAddressId(): string;
}
