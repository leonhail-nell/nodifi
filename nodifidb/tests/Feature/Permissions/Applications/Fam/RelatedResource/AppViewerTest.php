<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;

final class AppViewerTest extends IncludeRelatedResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('app_viewer');
    }
}
