<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;

final class AppViewerTest extends FlexResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('app_viewer');
    }
}
