<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;

final class GroupAppManagerTest extends GroupAppTest
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_manager');
    }
}
