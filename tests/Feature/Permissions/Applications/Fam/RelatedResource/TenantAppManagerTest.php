<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;
use PHPUnit\Framework\Attributes\Group;

#[Group('Permissions')]
#[Group('FAM')]
#[Group('FAM-Related')]
final class TenantAppManagerTest extends IncludeRelatedResource
{
    public function actor(): User
    {
        return $this->resolveActor('tenant_app_manager');
    }
}
