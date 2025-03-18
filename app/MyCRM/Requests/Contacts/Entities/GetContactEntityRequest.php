<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts\Entities;

use App\MyCRM\Requests\Contacts\GetContactRequest;

class GetContactEntityRequest extends GetContactRequest
{
    public function resolveEndpoint(): string
    {
        return "/contact/entity/{$this->id}";
    }
}
