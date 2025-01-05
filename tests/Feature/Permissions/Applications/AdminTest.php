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
class AdminTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs(
            $this->actor = $this->resolveActor('admin')
        );
    }

    /** @test */
    public function can_create_an_application(): void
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

        $this->assertDatabaseCount(Application::class, 1);
        $this->assertNull(Application::value('target'));
    }

    /** @test */
    public function can_read_an_application(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->guest()->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertFetchedOne($application);
    }

    /** @test */
    public function can_read_a_guest_application(): void
    {
        /** @var \App\Models\Application $application */
        $application = Application::factory()->guest()->create();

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

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
            'target' => null,
        ]);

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
    public function can_update_a_guest_application(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->guest()->create([
            'target' => null,
        ]);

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
    public function can_delete_an_application(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertNoContent();

        $this->assertDatabaseMissing(Application::class, [
            'id' => $application->id,
        ]);
    }

    /** @test */
    public function can_delete_a_guest_application(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->guest()->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertNoContent();

        $this->assertDatabaseMissing(Application::class, [
            'id' => $application->id,
        ]);
    }
}
