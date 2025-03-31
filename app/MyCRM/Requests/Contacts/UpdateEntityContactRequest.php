<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

class UpdateEntityContactRequest extends UpdateContactRequest
{
    public function resolveEndpoint(): string
    {
        return "/contact/entity/{$this->id}";
    }
}
