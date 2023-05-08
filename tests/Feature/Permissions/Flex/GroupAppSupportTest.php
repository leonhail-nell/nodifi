<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class GroupAppSupportTest extends FlexResource
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_support');
    }
}
