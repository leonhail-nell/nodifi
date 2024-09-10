<?php

declare(strict_types=1);

use App\Events\Application\Cloned;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('Services');

it('can run the clone application service', function () {
    $application = Application::factory()->grouped()->consumerIndividual()->create();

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
});

it('can clone address history and occupancies', function () {
    Carbon::setTestNow('2020-08-16');

    $application = Application::factory()->grouped()->consumerIndividual()->create();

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

    expect($clonedApplication->addresses->isNotEmpty())->toBeTrue();
    expect($clonedApplication->occupancies->isNotEmpty())->toBeTrue();
    expect($clonedApplication->occupancies->count())->toEqual($application->occupancies->count());
    expect($actualAddresses)->toEqualCanonicalizing([
        'Current' => [
            'start_date' => '2020-07-17',
            'end_date' => null,
            'residential_situation' => 'Mortgage - Owner Occupied',
        ],
        'Previous' => [
            'start_date' => '2017-07-16',
            'end_date' => '2020-07-16',
            'residential_situation' => 'Mortgage - Owner Occupied',
        ],
    ]);
});

it('can clone the people and all related financial objects', function () {
    $application = Application::factory()->grouped()->consumerJoint()->create();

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

    expect($clonedApplication->people->count())->toBe(2);
    expect($clonedApplication->parts_count)->toBe(2);

    foreach ($clonedApplication->people as $clonedPerson) {
        if ($clonedPerson->isPrimaryApplicant()) {
            expect($clonedPerson->incomes_count)->toBe(2);
            expect($clonedPerson->assets_count)->toBe(3);
            expect($clonedPerson->liabilities_count)->toBe(2);
            expect($clonedPerson->expenses_count)->toBe(4);
        } else {
            expect($clonedPerson->incomes_count)->toBe(3);
            expect($clonedPerson->assets_count)->toBe(0);
            expect($clonedPerson->liabilities_count)->toBe(1);
            expect($clonedPerson->expenses_count)->toBe(2);
        }
    }
});

it('can clone all the directors parts', function () {
    $application = Application::factory()->grouped()->commercialEntity()->create();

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

    expect($clonedApplication->businesses_count)->toBe(1);
    expect($clonedApplication->people_count)->toBe(3);
    expect($clonedApplication->parts_count)->toBe(4);

    foreach ($clonedApplication->people as $clonedPerson) {
        EnumAssertions::assertSameEnumLabel(PartKind::director(), $clonedPerson->parentParts->first()->kind->name);
    }
});

it('can clone application without any purchase records', function () {
    $application = Application::factory()->grouped()->consumerIndividual()->create();

    $clonedAppId = $this
        ->postJson(route('run-service', 'clone'), [
            'data' => [
                'source-application-id' => $application->id,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->json('data.clone-application-id');

    expect(Application::doesntHave('purchases')->where('id', $clonedAppId)->exists())->toBeTrue();
});

it('can clone application excluding assister submissions sub lender submission', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->draft()->withAssisterSubmissions()->consumerIndividual()->withLenderSubmissions()->create();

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
        expect($clonedApplication->sub()->doesntExist())->toBeTrue();
        expect($clonedApplication->assisterSubmissions()->doesntExist())->toBeTrue();
        expect($clonedApplication->lenderSubmissions()->doesntExist())->toBeTrue();
    });
});

it('will always set status to draft and stage to active and target is null', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->withAssisterSubmissions()->consumerIndividual()->withLenderSubmissions()->create();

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
        expect($clonedApplication->target)->toBeNull();
        EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $clonedApplication->status);
        EnumAssertions::assertSameEnum(ApplicationStage::active(), $clonedApplication->stage);
    });
});

it('must set the group id owner clone of cloned application', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->owned()->consumerIndividual()->create();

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
        expect($clonedApplication->owner->is($application->owner()->first()))->toBeTrue();
        expect($clonedApplication->group->is($application->group))->toBeTrue();
        expect(1)->toEqual($clonedApplication->clone);
    });
});

it('should validate if source application exists', function () {
    Event::fake(Cloned::class);

    $clonedAppId = $this
        ->postJson(route('run-service', 'clone'), [
            'data' => [
                'source-application-id' => 'i-do-not-exist',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(404);

    Event::assertNotDispatched(Cloned::class);
});

it('can clone application without duplicates', function () {
    $application = Application::factory()->consumerIndividual()->create();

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

    expect($clonedApplication->people_count)->toBe(1);
});

it('excludes resources that should not be cloned between applications', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()
        ->grouped()->draft()
        ->consumerIndividual()
        ->withBox()
        ->withBid()
        ->withBidLenders()
        ->withLeads()
        ->withAssisterSubmissions()
        ->withLenderSubmissions()
        ->withCommitments()
        ->withFlowStatuses()
        ->withPurchases()
        ->create();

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
        expect($clonedApplication->assisterSubmissions()->doesntExist())->toBeTrue();
        expect($clonedApplication->lenderSubmissions()->doesntExist())->toBeTrue();
        expect($clonedApplication->commitments()->doesntExist())->toBeTrue();
        expect($clonedApplication->leads()->doesntExist())->toBeTrue();
        expect($clonedApplication->bidLenders()->doesntExist())->toBeTrue();
        expect($clonedApplication->bid()->doesntExist())->toBeTrue();
        expect($clonedApplication->flowStatuses()->doesntExist())->toBeTrue();
        expect($clonedApplication->purchases()->doesntExist())->toBeTrue();
        expect($clonedApplication->box()->doesntExist())->toBeTrue();
    });
});

it('clones correctly when address and occupancy is attached to both a person and a business', function () {
    $application = Application::factory()->grouped()->commercialEntity()->create();

    $address = $application->addresses()->save(
        Address::factory()->make()
    );

    $address->businesses()->attach($application->businesses->first());

    $occupancy = $application->occupancies()->save(
        Occupancy::factory()->current()->make([
            'start_date' => Date::now()->subDays(30),
        ])
    );

    $occupancy->address()->associate($address);
    $occupancy->person()->associate($application->people->first());
    $occupancy->save();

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

    expect($clonedApplication->businesses_count)->toBe(1);
    expect($clonedApplication->people_count)->toBe(3);
    expect($clonedApplication->parts_count)->toBe(4);
});
