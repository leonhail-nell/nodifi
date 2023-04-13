<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class TenantAppManagerTest extends FlexResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('tenant_app_manager');
    }
}
