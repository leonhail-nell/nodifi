<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;

class GroupAppManagerTest extends FamResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_manager');
    }
}
