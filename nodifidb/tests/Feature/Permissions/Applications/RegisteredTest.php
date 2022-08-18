<?php

namespace Tests\Feature\Permissions\Applications;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Permissions
 */
class RegisteredTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    protected User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs(
            $this->actor = $this->resolveActor('user')
        );
    }

    /** @test */
    public function can_create_a_new_application()
    {
        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $this->actor->groups->first()->id,
            ]))
            ->assertStatus(201);

        $this->assertSame(1, $this->actor->applications()->count());
        $this->assertNull(Resources::getModel('applications')->value('target'));
    }

    /** @test */
    public function can_read_an_application()
    {
        /** @var \App\Models\Application $application */
        $application = $this->actor->applications()->save(
            FactoryHelpers::factory('applications')->make([
                'owner_user_id' => $this->actor->getKey(),
            ])
        );

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertFetchedOne($application);
    }

    /** @test */
    public function can_update_an_application()
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create();

        /** @var \App\Models\Application $application */
        $application = $this->actor->applications()->save(
            FactoryHelpers::factory('applications')->make([
                'owner_user_id' => $this->actor->getKey(),
                'target' => null,
            ])
        );

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]))
            ->assertOk();

        tap($application->fresh(), function (Application $application) use ($person) {
            $this->assertNull($application->target);
            $this->assertTrue($application->people->contains('id', $person->id));
        });
    }

    /** @test */
    public function cannot_delete_an_application()
    {
        /** @var \App\Models\Application $application */
        $application = $this->actor->applications()->save(
            FactoryHelpers::factory('applications')->make([
                'owner_user_id' => $this->actor->id,
            ])
        );

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertForbidden();

        $this->assertTrue(
            Resources::getModel('applications')::where('id', $application->getKey())->exists()
        );
    }

    /** @test */
    public function cannot_read_an_application_belonging_to_somebody_else()
    {
        /** @var \App\Models\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertForbidden();
    }

    /** @test */
    public function cannot_update_an_application_belonging_to_somebody_else()
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create();

        /** @var \App\Models\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]))
            ->assertForbidden();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->doesntExist()
        );
    }

    /** @test */
    public function cannot_delete_an_application_belonging_to_somebody_else()
    {
        /** @var \App\Models\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertForbidden();

        $this->assertTrue(
            Resources::getModel('applications')::where('id', $application->getKey())->exists()
        );
    }
}
