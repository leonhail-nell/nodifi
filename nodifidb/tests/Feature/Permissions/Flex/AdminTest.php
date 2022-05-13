<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class AdminTest extends FlexResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('admin');
    }
}
