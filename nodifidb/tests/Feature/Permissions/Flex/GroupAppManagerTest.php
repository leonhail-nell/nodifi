<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class GroupAppManagerTest extends FlexResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_manager');
    }
}
