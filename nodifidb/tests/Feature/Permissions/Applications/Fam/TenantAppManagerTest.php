<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;

class TenantAppManagerTest extends FamResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('tenant_app_manager');
    }
}
