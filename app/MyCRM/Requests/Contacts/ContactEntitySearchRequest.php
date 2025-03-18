<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

use Saloon\Traits\Plugins\HasTimeout;

class ContactEntitySearchRequest extends ContactSearchRequest
{
    use HasTimeout;

    protected int $connectTimeout = 30;

    protected int $requestTimeout = 60;

    public function resolveEndpoint(): string
    {
        return '/contact/search/entity';
    }
}
