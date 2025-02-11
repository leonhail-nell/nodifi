<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;
use PHPUnit\Framework\Attributes\Group;

#[Group('Permissions')]
#[Group('FAM')]
#[Group('FAM-Related')]
final class AppViewerTest extends IncludeRelatedResource
{
    public function actor(): User
    {
        return $this->resolveActor('app_viewer');
    }
}
