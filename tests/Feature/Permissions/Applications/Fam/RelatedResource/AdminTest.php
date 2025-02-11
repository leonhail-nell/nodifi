<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;
use PHPUnit\Framework\Attributes\Group;

#[Group('Permissions')]
#[Group('FAM')]
#[Group('FAM-Related')]
final class AdminTest extends IncludeRelatedResource
{
    public function actor(): User
    {
        return $this->resolveActor('admin');
    }
}
