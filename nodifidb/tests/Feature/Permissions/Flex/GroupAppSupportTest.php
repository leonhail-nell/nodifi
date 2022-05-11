<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class GroupAppSupportTest extends FlexResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_support');
    }
}
