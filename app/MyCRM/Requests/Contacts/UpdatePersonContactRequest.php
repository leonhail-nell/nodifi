<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

class UpdatePersonContactRequest extends UpdateContactRequest
{
    public function resolveEndpoint(): string
    {
        return "/contact/person/{$this->id}";
    }
}
