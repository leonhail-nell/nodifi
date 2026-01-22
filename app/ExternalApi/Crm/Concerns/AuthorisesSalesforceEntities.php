<?php

declare(strict_types=1);

namespace App\ExternalApi\Crm\Concerns;

use App\ExternalApi\Crm\Exceptions\CrmException;
use App\Nodifi\Enum\RoleName;
use App\User;

trait AuthorisesSalesforceEntities
{
    /**
     * Authorize access to a Salesforce entity.
     *
     * @param  class-string<CrmException>  $exceptionClass  The exception class to throw
     */
    protected function authorise(
        User $user,
        ?int $ownerId,
        ?int $brokerGroupId,
        string $entityId,
        string $exceptionClass,
    ): void {
        // Admin and Tenant App Manager users can access any entity
        if ($user->hasRole([RoleName::Admin, RoleName::TenantAppManager])) {
            return;
        }

        // Entity must have an owner or broker group assigned
        if (blank($ownerId) && blank($brokerGroupId)) {
            throw $exceptionClass::missingOwner($entityId);
        }

        // Allow access if user is the owner
        if ($ownerId == $user->id) {
            return;
        }

        // Allow access if user's default group matches the broker group
        if ($brokerGroupId == $user->defaultGroup?->id) {
            return;
        }

        // Access denied
        throw $exceptionClass::unauthorised($entityId);
    }
}
