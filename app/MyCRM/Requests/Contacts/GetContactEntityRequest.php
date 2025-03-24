<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

class GetContactEntityRequest extends GetContactRequest
{
    public function resolveEndpoint(): string
    {
        return "/contact/entity/{$this->id}";
    }
}
