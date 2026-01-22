<?php

declare(strict_types=1);

namespace App\ExternalApi\Crm\Exceptions;

final class OrganisationException extends CrmException
{
    protected static function entityName(): string
    {
        return 'Organisation';
    }
}
