<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

class CreatePersonContactRequest extends CreateContactRequest
{
    public function resolveEndpoint(): string
    {
        return '/contact/person';
    }
}
