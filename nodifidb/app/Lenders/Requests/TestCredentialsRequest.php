<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Requests;

use App\Nodifi\Lenders\Credentials\Credentials;
use Sammyjo20\Saloon\Http\SaloonRequest;

class TestCredentialsRequest extends SaloonRequest
{
    public function __construct(protected Credentials $credentials)
    {
    }
}
