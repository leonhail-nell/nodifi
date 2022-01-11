<?php

namespace App\Nodifi\SimpleKyc\Exceptions;

use InvalidArgumentException;

class InvalidApplication extends InvalidArgumentException
{
    public static function validationFailed(array $response)
    {
        return new self(vsprintf('%s: %s', [
            data_get($response, 'message'),
            implode(' ', static::mapErrorStack(data_get($response, 'error_stack'))),
        ]));
    }

    protected static function mapErrorStack(array $errors): array
    {
        $map = [
            'BN is not valid.' => 'The specified ABN is not valid.',
        ];

        return array_map(fn ($error) => array_key_exists($error, $map) ? $map[$error] : $error, $errors);
    }
}
