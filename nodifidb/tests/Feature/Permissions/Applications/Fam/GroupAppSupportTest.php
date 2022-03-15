<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;

class GroupAppSupportTest extends FamResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_support');
    }
}
