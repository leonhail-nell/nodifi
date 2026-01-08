<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Concerns;

use App\Enums\RequestHeader;

trait HasNoUser
{
    protected function requiresUser(): bool
    {
        return false;
    }

    protected function requiredHeaders(): array
    {
        return [
            RequestHeader::NodifiGroupId->value,
        ];
    }
}
