<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\Models\Application\Application;
use App\User;
use Laravel\Passport\Passport;

final class GroupAppManagerTest extends IncludeRelatedResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_manager');
    }

    /**
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function it_includes_the_requested_related_resource(
        string $resource,
        string $relationship,
        string $relationshipName
    ) {
        $application = factory(Application::class)
            ->state("with-{$relationship}")
            ->create()
            ->load($relationship);

        Passport::actingAs($this->actor());

        $this
            ->withResourceType('applications')
            ->doRead($application->getKey(), [
                'include' => $relationshipName,
            ])
            ->assertStatus(400);
    }
}
