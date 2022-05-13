<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class GroupUserManagerTest extends FlexResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('group_user_manager');
    }
}
