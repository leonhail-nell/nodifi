<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part as PartEnum;
use Illuminate\Support\Facades\Date;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AppCloneServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_run_the_clone_application_service()
    {
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-individual'])->create();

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
    public function it_can_clone_address_history()
    {
        Date::setTestNow('2020-08-16');

        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-individual'])->create();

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
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-joint'])->create();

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
                $this->assertSame(2, $clonedPerson->expenses_count);
            } else {
                $this->assertSame(3, $clonedPerson->incomes_count);
                $this->assertSame(0, $clonedPerson->assets_count);
                $this->assertSame(1, $clonedPerson->liabilities_count);
                $this->assertSame(1, $clonedPerson->expenses_count);
            }
        }
    }

    /** @test */
    public function it_can_clone_all_the_directors_parts()
    {
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'commercial-entity'])->create();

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
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'consumer-individual'])->create();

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
    public function it_should_clone_application_and_not_include_assister_submissions()
    {
        $application = FactoryHelpers::factory('applications')->states(['grouped', 'with-assisterSubmissions', 'consumer-individual'])->create();

        $clonedAppId = $this
            ->postJson(route('run-service', 'clone'), [
                'data' => [
                    'source-application-id' => $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->json('data.clone-application-id');

        $this->assertTrue(
            Application::doesntHave('assisterSubmissions')->where('id', $clonedAppId)->exists()
        );
    }
}
