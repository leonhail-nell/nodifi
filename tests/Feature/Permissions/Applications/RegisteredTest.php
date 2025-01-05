<?php

namespace Tests\Feature\Permissions\Applications;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Person;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Facades\Bus;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Permissions
 */
class RegisteredTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs(
            $this->actor = $this->resolveActor('user')
        );
    }

    /** @test */
    public function can_create_a_new_application(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $this->actor->groups->first()->id,
            ]))
            ->assertStatus(201);

        $this->assertSame(1, $this->actor->applications()->count());
        $this->assertNull(Application::value('target'));
    }

    /** @test */
    public function can_read_an_application(): void
    {
        /** @var \App\Models\Application $application */
        $application = $this->actor->applications()->save(
            Application::factory()->make([
                'owner_user_id' => $this->actor->getKey(),
            ])
        );

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertFetchedOne($application);
    }

    /** @test */
    public function can_update_an_application(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application $application */
        $application = $this->actor->applications()->save(
            Application::factory()->make([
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
    public function cannot_delete_an_application(): void
    {
        /** @var \App\Models\Application $application */
        $application = $this->actor->applications()->save(
            Application::factory()->make([
                'owner_user_id' => $this->actor->id,
            ])
        );

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertForbidden();

        $this->assertDatabaseHas(Application::class, [
            'id' => $application->getKey(),
        ]);
    }

    /** @test */
    public function cannot_read_an_application_belonging_to_somebody_else(): void
    {
        /** @var \App\Models\Application $application */
        $application = Application::factory()->owned()->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertForbidden();
    }

    /** @test */
    public function cannot_update_an_application_belonging_to_somebody_else(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application $application */
        $application = Application::factory()->owned()->create();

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
    public function cannot_delete_an_application_belonging_to_somebody_else(): void
    {
        /** @var \App\Models\Application $application */
        $application = Application::factory()->owned()->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertForbidden();

        $this->assertDatabaseHas(Application::class, [
            'id' => $application->getKey(),
        ]);
    }
}
