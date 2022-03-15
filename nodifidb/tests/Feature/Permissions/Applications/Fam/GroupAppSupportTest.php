<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;

final class GroupAppSupportTest extends GroupAppTest
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_support');
    }
}
