<?php

declare(strict_types=1);

use App\Events\Application\Cloned;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Services\AppCloneService;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseMissing;

uses(TenantedTestCase::class)->group('Services');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('admin'));
});

it('can run the clone application service', function () {
    $application = Application::factory()->grouped()->consumerIndividual()->create();

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    expect($service)
        ->responseStatus->toBe(200)
        ->responseData->{'data'}->{'source-application-id'}->toBe($application->id);
});

it('can clone address history and occupancies', function () {
    Carbon::setTestNow('2020-08-16');

    $application = Application::factory()->grouped()->consumerIndividual()->create();

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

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

    expect($clonedApplication)
        ->addresses->isNotEmpty()->toBeTrue()
        ->occupancies->isNotEmpty()->toBeTrue()
        ->occupancies->count()->toEqual($application->occupancies->count());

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

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    $clonedApplication = Application::query()
        ->withCount('parts')
        ->with([
            'people' => fn ($q) => $q->withCount('incomes', 'assets', 'liabilities', 'expenses'),
        ])
        ->find($clonedAppId);

    expect($clonedApplication)
        ->people->count()->toBe(2)
        ->parts_count->toBe(2);

    foreach ($clonedApplication->people as $clonedPerson) {
        if ($clonedPerson->isPrimaryApplicant()) {
            expect($clonedPerson)
                ->incomes_count->toBe(2)
                ->assets_count->toBe(3)
                ->liabilities_count->toBe(2)
                ->expenses_count->toBe(4);
        } else {
            expect($clonedPerson)
                ->incomes_count->toBe(3)
                ->assets_count->toBe(0)
                ->liabilities_count->toBe(1)
                ->expenses_count->toBe(2);
        }
    }
});

it('can clone all the directors parts', function () {
    $application = Application::factory()->grouped()->commercialEntity()->create();

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    $clonedApplication = Application::query()
        ->with('people.parentParts.kind')
        ->withCount('businesses', 'people', 'parts')
        ->find($clonedAppId);

    expect($clonedApplication)
        ->businesses_count->toBe(1)
        ->people_count->toBe(3)
        ->parts_count->toBe(4);

    foreach ($clonedApplication->people as $clonedPerson) {
        EnumAssertions::assertSameEnumLabel(PartKind::director(), $clonedPerson->parentParts->first()->kind->name);
    }
});

it('can clone application without any purchase records', function () {
    $application = Application::factory()->grouped()->consumerIndividual()->create();

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    assertDatabaseMissing('purchases', [
        'id' => $clonedAppId,
    ]);
});

it('can clone application excluding assister submissions sub lender submission', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->draft()->withAssisterSubmissions()->consumerIndividual()->withLenderSubmissions()->create();

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
        return $e->eventName === 'run.clone'
            && $e->application->is($application);
    });

    tap(Application::find($clonedAppId), function (Application $clonedApplication) {
        expect($clonedApplication)
            ->sub()->doesntExist()->toBeTrue()
            ->assisterSubmissions()->doesntExist()->toBeTrue()
            ->lenderSubmissions()->doesntExist()->toBeTrue();
    });
});

it('will always set status to new and stage to new and target is null', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->withAssisterSubmissions()->consumerIndividual()->withLenderSubmissions()->create();

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
        return $e->eventName === 'run.clone'
            && $e->application->is($application);
    });

    tap(Application::find($clonedAppId), function (Application $clonedApplication) {
        expect($clonedApplication)->target->toBeNull();

        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $clonedApplication->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $clonedApplication->stage);
    });
});

it('must set the group id owner clone of cloned application', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->owned()->consumerIndividual()->create();

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
        return $e->eventName === 'run.clone'
            && $e->application->is($application);
    });

    tap(Application::find($clonedAppId), function (Application $clonedApplication) use ($application) {
        expect($clonedApplication)
            ->owner->is($application->owner()->first())->toBeTrue()
            ->group->is($application->group)->toBeTrue()
            ->clone->toBe(1);
    });
});

it('should validate if source application exists', function () {
    Event::fake(Cloned::class);

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => 'i-do-not-exist',
        ],
    ], false);

    $service->run();

    expect($service->responseStatus)->toBe(404);

    Event::assertNotDispatched(Cloned::class);
});

it('can clone application without duplicates', function () {
    $application = Application::factory()->consumerIndividual()->create();

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    expect(Person::where('application_id', $clonedAppId)->count())->toBe(1);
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

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
        return $e->eventName === 'run.clone'
            && $e->application->is($application);
    });

    tap(Application::find($clonedAppId), function (Application $clonedApplication) {
        expect($clonedApplication)
            ->assisterSubmissions()->doesntExist()->toBeTrue()
            ->lenderSubmissions()->doesntExist()->toBeTrue()
            ->commitments()->doesntExist()->toBeTrue()
            ->leads()->doesntExist()->toBeTrue()
            ->bidLenders()->doesntExist()->toBeTrue()
            ->bid()->doesntExist()->toBeTrue()
            ->flowStatuses()->doesntExist()->toBeTrue()
            ->purchases()->doesntExist()->toBeTrue()
            ->box()->doesntExist()->toBeTrue();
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

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    $clonedApplication = Application::query()
        ->with('people.parentParts.kind')
        ->withCount('businesses', 'people', 'parts')
        ->find($clonedAppId);

    expect($clonedApplication)
        ->businesses_count->toBe(1)
        ->people_count->toBe(3)
        ->parts_count->toBe(4);
});

it('returns 403 when the authenticated user cannot access the application', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->owned()->consumerIndividual()->create();

    $user = $this->resolveActor('user');
    Passport::actingAs($user);

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    expect($service->responseStatus)->toBe(403);

    Event::assertNotDispatched(Cloned::class);
});

it('returns 400 when source-application-id is missing from the payload', function () {
    Event::fake(Cloned::class);

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [],
    ], false);

    $service->run();

    expect($service->responseStatus)->toBe(400);
    expect($service->responseData['message'])->toBe('The member data.source-application-id is required.');

    Event::assertNotDispatched(Cloned::class);
});

it('clones correctly when there are multiple director with complete FO and occupancies in a company', function () {
    $application = Application::factory()->grouped()->commercialEntity()->create();

    $address = $application->addresses()->save(
        Address::factory()->make()
    );

    $address->businesses()->attach($application->businesses->first());

    $person1 = $application->people->first();

    $address1 = $application->addresses()->save(
        Address::factory()->make()
    );

    $occupancy1 = $application->occupancies()->save(
        Occupancy::factory()->current()->make([
            'start_date' => Date::now()->subDays(30),
        ])
    );

    $occupancy1->address()->associate($address1);
    $occupancy1->save();
    $occupancy1->person()->associate($person1);
    $occupancy1->save();

    $asset1 = $application->assets()->save(
        Asset::factory()->make()
    );
    $asset1->people()->save($person1);
    $asset1->address()->associate($address1);
    $asset1->save();

    $liability1 = $application->liabilities()->save(
        Liability::factory()->make()
    );
    $liability1->assets()->attach($asset1);
    $liability1->people()->save($person1);

    $expense1 = $application->expenses()->save(
        Expense::factory()->make()
    );
    $expense1->liabilities()->attach($expense1);
    $expense1->people()->save($person1);

    $person2 = $application->people[1];

    $address2 = $application->addresses()->save(
        Address::factory()->make()
    );

    $occupancy2 = $application->occupancies()->save(
        Occupancy::factory()->current()->make([
            'start_date' => Date::now()->subDays(30),
        ])
    );

    $occupancy2->address()->associate($address2);
    $occupancy2->save();
    $occupancy2->person()->associate($person2);
    $occupancy2->save();

    $asset2 = $application->assets()->save(
        Asset::factory()->make()
    );
    $asset2->people()->save($person2);
    $asset2->address()->associate($address2);
    $asset2->save();

    $liability2 = $application->liabilities()->save(
        Liability::factory()->make()
    );
    $liability2->assets()->attach($asset2);
    $liability2->people()->save($person2);

    $expense2 = $application->expenses()->save(
        Expense::factory()->make()
    );
    $expense2->liabilities()->attach($expense2);
    $expense2->people()->save($person2);

    $person3 = $application->people->last();

    $address3 = $application->addresses()->save(
        Address::factory()->make()
    );

    $occupancy3 = $application->occupancies()->save(
        Occupancy::factory()->current()->make([
            'start_date' => Date::now()->subDays(30),
        ])
    );

    $occupancy3->address()->associate($address3);
    $occupancy3->save();
    $occupancy3->person()->associate($person3);
    $occupancy3->save();

    $asset3 = $application->assets()->save(
        Asset::factory()->make()
    );
    $asset3->people()->save($person3);
    $asset3->address()->associate($address3);
    $asset3->save();

    $liability3 = $application->liabilities()->save(
        Liability::factory()->make()
    );
    $liability3->assets()->attach($asset3);
    $liability3->people()->save($person3);

    $expense3 = $application->expenses()->save(
        Expense::factory()->make()
    );
    $expense3->liabilities()->attach($expense3);
    $expense3->people()->save($person3);

    AppCloneService::$routeName = 'clone';

    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);

    $service->run();

    $clonedAppId = $service->responseData['data']['clone-application-id'];

    $clonedApplication = Application::query()
        ->with('people.parentParts.kind')
        ->withCount('businesses', 'people', 'parts')
        ->find($clonedAppId);

    expect($clonedApplication)
        ->businesses_count->toBe(1)
        ->people_count->toBe(3)
        ->parts_count->toBe(4);
});

it('clones crm entities', function () {
    $application = Application::factory()->withLoan()->create();

    $application->people()->save($person = Person::factory()
        ->for(Individual::factory()->ownedByBrokerGroup())
        ->create()
    );

    AddApplicationPart::make($application)
        ->add($person)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    $application->businesses()->save($business = Business::factory()
        ->for(Organisation::factory()->ownedByBrokerGroup())
        ->create()
    );

    AddApplicationPart::make($application)
        ->add($business)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AppCloneService::$routeName = 'clone';
    $service = new AppCloneService([
        'data' => [
            'source-application-id' => $application->id,
        ],
    ], false);
    $service->run();

    $cloned = Application::find($service->responseData['data']['clone-application-id']);

    expect($cloned)
        ->people->first()->individual_id->not->toBeNull()
        ->people->first()->individual_id->toBe($application->people->first()->individual_id)
        ->businesses->first()->organisation->not->toBeNull()
        ->businesses->first()->organisation_id->toBe($application->businesses->first()->organisation_id);
});
