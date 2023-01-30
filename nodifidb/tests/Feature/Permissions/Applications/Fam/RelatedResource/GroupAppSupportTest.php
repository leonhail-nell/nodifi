<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\User;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;

final class GroupAppSupportTest extends IncludeRelatedResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_support');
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
        $application = FactoryHelpers::factory('applications')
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
