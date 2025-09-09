<?php

namespace Tests\Feature\Permissions\Applications\Fam\RelatedResource;

use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[Group('Permissions')]
#[Group('FAM')]
#[Group('FAM-Related')]
final class GroupAppSupportTest extends IncludeRelatedResource
{
    public function actor(): User
    {
        return $this->resolveActor('group_app_support');
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_includes_the_requested_related_resource(
        string $resource,
        string $relationship,
        string $relationshipName,
        string $model,
    ): void {
        $state = sprintf('with%s', Str::ucfirst($relationship));

        $application = Application::factory()->{$state}()
            ->create()
            ->load($relationship);

        Passport::actingAs($this->actor());

        $this
            ->withResourceType('applications')
            ->doRead($application->getKey(), [
                'include' => $relationshipName,
            ])
            ->assertBadRequest();
    }
}
