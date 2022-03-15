<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;

final class AdminTest extends FamResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('admin');
    }
}
