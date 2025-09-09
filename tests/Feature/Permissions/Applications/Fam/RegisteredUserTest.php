<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\Models\Application\Application;
use App\User;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\FactoryHelpers;

#[Group('Permissions')]
#[Group('FAM')]
#[Group('FAM-Resource')]
final class RegisteredUserTest extends FamResource
{
    public function actor(): User
    {
        return $this->resolveActor('user');
    }

    /**
     * This exists only to be able to run create tests for this actor exclusively.
     *
     *
     **/
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_create_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::can_create_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run read tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_read_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::can_read_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run update tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_update_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::can_update_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run delete tests for this actor exclusively.
     */
    #[DataProvider('famResourceProvider')]
    #[Test]
    public function can_delete_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        parent::can_delete_a_resource(...func_get_args());
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function cannot_read_another_users_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create();

        $related = $this->attachRelationship($resource, $method, $application, $model);

        $this
            ->withResourceType($resource)
            ->doRead($related->getKey())
            ->assertForbidden();
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function cannot_update_another_users_resources(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create();

        $related = $this->attachRelationship($resource, $method, $application, $model);

        if ($resource === 'bid-lenders') {
            $this->cannotUpdateBidLender($application);

            return;
        }

        $payload = $this->payload("fam/update-{$resource}", [
            'id' => $related->getKey(),
            'attributes' => ($attributes = FactoryHelpers::apiFactory($resource))->toArray(),
        ]);

        $this
            ->withResourceType($resource)
            ->doUpdate($payload)
            ->assertForbidden();

        $this->assertTrue(
            $application->whereHas($method, function ($query) use ($related, $attributes) {
                $query->where(array_merge([
                    'id' => $related->getKey(),
                ], FactoryHelpers::normalise($attributes)->toArray()));
            })->doesntExist()
        );
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function cannot_delete_another_users_resources(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create();

        $related = $this->attachRelationship($resource, $method, $application, $model);

        $this
            ->withResourceType($resource)
            ->doDelete($related->getKey())
            ->assertForbidden();

        $this->assertTrue(
            $application->has($method)->exists()
        );
    }
}
