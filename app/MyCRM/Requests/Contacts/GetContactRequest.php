<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

use App\MyCRM\Request;
use Saloon\Enums\Method;

abstract class GetContactRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected int $id,
    ) {}
}
