<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;

/**
 * @group Permissions
 * @group FAM
 * @group FAM-Related
 */
final class AppViewerTest extends IncludeRelatedResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('app_viewer');
    }
}
