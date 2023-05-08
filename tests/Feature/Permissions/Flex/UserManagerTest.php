<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class UserManagerTest extends FlexResource
{
    public function actor(): User
    {
        return $this->resolveActor('user_manager');
    }
}
