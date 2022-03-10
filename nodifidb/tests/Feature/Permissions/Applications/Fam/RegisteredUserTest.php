<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;

class RegisteredUserTest extends FamResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('user');
    }
}
