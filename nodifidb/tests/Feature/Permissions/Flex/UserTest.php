<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class UserTest extends FlexResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('user');
    }
}
