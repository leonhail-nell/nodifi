<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;

final class TenantAppManagerTest extends IncludeRelatedResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('tenant_app_manager');
    }
}
