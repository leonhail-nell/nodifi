<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

class ContactPersonSearchRequest extends ContactSearchRequest
{
    public function resolveEndpoint(): string
    {
        return '/contact/search/person';
    }
}
