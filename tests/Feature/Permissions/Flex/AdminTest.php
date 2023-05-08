<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class AdminTest extends FlexResource
{
    public function actor(): User
    {
        return $this->resolveActor('admin');
    }
}
