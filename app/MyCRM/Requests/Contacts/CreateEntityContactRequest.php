<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

class CreateEntityContactRequest extends CreateContactRequest
{
    public function resolveEndpoint(): string
    {
        return '/contact/entity';
    }
}
