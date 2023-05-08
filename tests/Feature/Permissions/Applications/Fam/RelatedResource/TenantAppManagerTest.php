<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;

/**
 * @group Permissions
 * @group FAM
 * @group FAM-Related
 */
final class TenantAppManagerTest extends IncludeRelatedResource
{
    public function actor(): User
    {
        return $this->resolveActor('tenant_app_manager');
    }
}
