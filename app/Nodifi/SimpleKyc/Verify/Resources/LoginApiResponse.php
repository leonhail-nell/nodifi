<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\Concerns\Makeable;
use Spatie\DataTransferObject\DataTransferObject;

class LoginApiResponse extends DataTransferObject
{
    use Makeable;

    public int $response;

    public string $message;

    public string $token;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'token' => data_get($parameters, 'token', ''),
        ] + $parameters);
    }
}
