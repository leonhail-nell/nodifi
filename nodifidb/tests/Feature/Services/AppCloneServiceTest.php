<?php

namespace Tests\Feature\Services;

use App\Events\Application\Cloned;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part as PartEnum;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

class AppCloneServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_run_the_clone_application_service()
    {
        $application = factory(Application::class)->states(['grouped', 'consumer-individual'])->create();

        $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'source-application-id' => $application->id,
            ]);
    }

    /** @test */
    public function it_can_clone_address_history_and_occupancies()
    {
        Date::setTestNow('2020-08-16');

        $application = factory(Application::class)->states(['grouped', 'consumer-individual'])->create();

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.clone-application-id');

        $clonedApplication = Application::with('addresses')->find($clonedAppId);

        $actualAddresses = $clonedApplication->primaryApplicant()->occupancies->mapWithKeys(function ($occupancy) {
            return [
                $occupancy->occupancy_situation => [
                    'start_date' => $occupancy->start_date->format('Y-m-d'),
                    'end_date' => $occupancy->end_date ? $occupancy->end_date->format('Y-m-d') : null,
                    'residential_situation' => $occupancy->residential_situation,
                ],
            ];
        })->toArray();

        $this->assertTrue($clonedApplication->addresses->isNotEmpty());
        $this->assertTrue($clonedApplication->occupancies->isNotEmpty());
        $this->assertEquals($application->occupancies->count(), $clonedApplication->occupancies->count());
        $this->assertEqualsCanonicalizing([
            'Current' => [
                'start_date' => '2020-07-17',
                'end_date' => null,
                'residential_situation' => 'Mortgage - Owner Occupied',
            ],
            'Previous' => [
                'start_date' => '2020-07-17',
                'end_date' => '2020-08-15',
                'residential_situation' => 'Mortgage - Owner Occupied',
            ],
        ], $actualAddresses);
    }

    /** @test */
    public function it_can_clone_the_people_and_all_related_financial_objects()
    {
        $application = factory(Application::class)->states(['grouped', 'consumer-joint'])->create();

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.clone-application-id');

        $clonedApplication = Application::query()
            ->withCount('parts')
            ->with([
                'people' => fn ($q) => $q->withCount('incomes', 'assets', 'liabilities', 'expenses'),
            ])
            ->find($clonedAppId);

        $this->assertSame(2, $clonedApplication->people->count());
        $this->assertSame(2, $clonedApplication->parts_count);

        foreach ($clonedApplication->people as $clonedPerson) {
            if ($clonedPerson->isPrimaryApplicant()) {
                $this->assertSame(2, $clonedPerson->incomes_count);
                $this->assertSame(3, $clonedPerson->assets_count);
                $this->assertSame(2, $clonedPerson->liabilities_count);
                $this->assertSame(4, $clonedPerson->expenses_count);
            } else {
                $this->assertSame(3, $clonedPerson->incomes_count);
                $this->assertSame(0, $clonedPerson->assets_count);
                $this->assertSame(1, $clonedPerson->liabilities_count);
                $this->assertSame(2, $clonedPerson->expenses_count);
            }
        }
    }

    /** @test */
    public function it_can_clone_all_the_directors_parts()
    {
        $application = factory(Application::class)->states(['grouped', 'commercial-entity'])->create();

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.clone-application-id');

        $clonedApplication = Application::query()
            ->with('people.parentParts.kind')
            ->withCount('businesses', 'people', 'parts')
            ->find($clonedAppId);

        $this->assertSame(1, $clonedApplication->businesses_count);
        $this->assertSame(3, $clonedApplication->people_count);
        $this->assertSame(4, $clonedApplication->parts_count);

        foreach ($clonedApplication->people as $clonedPerson) {
            EnumAssertions::assertSameEnumLabel(PartEnum::director(), $clonedPerson->parentParts->first()->kind->name);
        }
    }

    /** @test */
    public function it_can_clone_application_without_any_purchase_records()
    {
        $application = factory(Application::class)->states(['grouped', 'consumer-individual'])->create();

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.clone-application-id');

        $this->assertTrue(
            Application::doesntHave('purchases')->where('id', $clonedAppId)->exists()
        );
    }

    /** @test */
    public function it_can_clone_application_excluding_assister_submissions_sub_lender_submission()
    {
        Event::fake(Cloned::class);

        $application = factory(Application::class)->states([
            'grouped',
            'draft',
            'with-assisterSubmissions',
            'consumer-individual',
            'with-lenderSubmissions',
        ])->create();

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.clone-application-id');

        Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
            return $e->eventName === 'run.clone'
                && $e->application->is($application);
        });

        tap(Application::find($clonedAppId), function (Application $clonedApplication) {
            $this->assertTrue(
                $clonedApplication->sub()->doesntExist(),
                $clonedApplication->assisterSubmissions()->doesntExist(),
                $clonedApplication->lenderSubmissions()->doesntExist(),
            );
        });
    }

    /** @test */
    public function it_will_always_set_status_to_draft_and_stage_to_active_and_target_is_null()
    {
        Event::fake(Cloned::class);

        $application = factory(Application::class)->states([
            'grouped',
            'with-assisterSubmissions',
            'consumer-individual',
            'with-lenderSubmissions',
        ])->create();

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.clone-application-id');

        Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
            return $e->eventName === 'run.clone'
                && $e->application->is($application);
        });

        tap(Application::find($clonedAppId), function (Application $clonedApplication) {
            $this->assertNull($clonedApplication->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $clonedApplication->status);
            EnumAssertions::assertSameEnum(ApplicationStage::active(), $clonedApplication->stage);
        });
    }

    /** @test */
    public function it_must_set_the_group_id_owner_clone_of_cloned_application()
    {
        Event::fake(Cloned::class);

        $application = factory(Application::class)->states([
            'grouped',
            'owned',
            'consumer-individual',
        ])->create();

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.clone-application-id');

        Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
            return $e->eventName === 'run.clone'
                && $e->application->is($application);
        });

        tap(Application::find($clonedAppId), function (Application $clonedApplication) use ($application) {
            $this->assertTrue($clonedApplication->owner->is($application->owner()->first()));
            $this->assertTrue($clonedApplication->group->is($application->group));
            $this->assertEquals($clonedApplication->clone, 1);
        });
    }

    /** @test */
    public function it_should_validate_if_source_application_exists()
    {
        Event::fake(Cloned::class);

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => 'i-do-not-exist',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(404);

        Event::assertNotDispatched(Cloned::class);
    }

    /** @test */
    public function it_can_clone_application_without_duplicates()
    {
        $application = factory(Application::class)->state('consumer-individual')->create();

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.clone-application-id');

        $clonedApplication = Application::withCount('people')
                                ->find($clonedAppId);

        $this->assertSame(1, $clonedApplication->people_count);
    }
}
