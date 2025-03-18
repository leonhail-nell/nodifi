<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

class GetContactPersonRequest extends GetContactRequest
{
    public function resolveEndpoint(): string
    {
        return "/contact/person/{$this->id}";
    }
}
