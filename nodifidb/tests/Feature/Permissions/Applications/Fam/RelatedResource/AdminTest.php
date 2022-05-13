<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;

final class AdminTest extends IncludeRelatedResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('admin');
    }
}
