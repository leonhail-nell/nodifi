<?php

namespace App\Nodifi\Lixi\Resources\Contracts;

interface ResidentialAddress
{
    public function residentialAddressId(): string;

    public function toNodifi(): array;
}
