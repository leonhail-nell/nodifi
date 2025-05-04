<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Enums\RequestHeader;
use Illuminate\Auth\Access\AuthorizationException;

class ClientAuthorizationException extends AuthorizationException
{
    public static function missingGroupOrUser(): self
    {
        return new self(vsprintf('Missing `%s` or `%s` headers.', [
            RequestHeader::NodifiGroupId->value,
            RequestHeader::NodifiUserId->value,
        ]));
    }

    public static function inaccessibleGroupOrUserInactive(): self
    {
        return new self('Inaccessible group or user inactive.');
    }
}
