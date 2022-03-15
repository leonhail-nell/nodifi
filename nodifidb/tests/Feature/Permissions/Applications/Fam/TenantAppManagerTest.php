<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;

final class TenantAppManagerTest extends FamResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('tenant_app_manager');
    }
}
