<?php

declare(strict_types=1);

use App\Actions\Applications\CloneApplication;
use App\Events\Application\Cloned;
use App\Exceptions\Applications\CloneException;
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
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Auth\Access\AuthorizationException;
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

it('can run the clone application action', function () {
    $application = Application::factory()->grouped()->consumerIndividual()->create();

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    expect($clone)
        ->toBeInstanceOf(Application::class)
        ->id->not->toBe($application->id)
        ->source_application_id->toBe($application->id);
});

it('can clone address history and occupancies', function () {
    Carbon::setTestNow('2020-08-16');

    $application = Application::factory()->grouped()->consumerIndividual()->create();

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    $clonedApplication = Application::with('addresses')->find($clone->id);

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

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    $clonedApplication = Application::query()
        ->withCount('parts')
        ->with([
            'people' => fn ($q) => $q->withCount('incomes', 'assets', 'liabilities', 'expenses'),
        ])
        ->find($clone->id);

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

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    $clonedApplication = Application::query()
        ->with('people.parentParts.kind')
        ->withCount('businesses', 'people', 'parts')
        ->find($clone->id);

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

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    assertDatabaseMissing('purchases', [
        'id' => $clone->id,
    ]);
});

it('can clone application excluding assister submissions sub lender submission', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->draft()->withAssisterSubmissions()->consumerIndividual()->withLenderSubmissions()->create();

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
        return $e->eventName === 'run.clone'
            && $e->application->is($application);
    });

    expect($clone)
        ->sub()->doesntExist()->toBeTrue()
        ->assisterSubmissions()->doesntExist()->toBeTrue()
        ->lenderSubmissions()->doesntExist()->toBeTrue();
});

it('will always set status to new and stage to new and target is null', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->withAssisterSubmissions()->consumerIndividual()->withLenderSubmissions()->create();

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
        return $e->eventName === 'run.clone'
            && $e->application->is($application);
    });

    expect($clone)->target->toBeNull();

    EnumAssertions::assertSameEnum(ApplicationStatus::new(), $clone->status);
    EnumAssertions::assertSameEnum(ApplicationStage::new(), $clone->stage);
});

it('must set the group id owner clone of cloned application', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->owned()->consumerIndividual()->create();

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
        return $e->eventName === 'run.clone'
            && $e->application->is($application);
    });

    expect($clone)
        ->owner->is($application->owner()->first())->toBeTrue()
        ->group->is($application->group)->toBeTrue()
        ->clone->toBe(1);
});

it('returns the cloned application with source_application_id set', function () {
    $application = Application::factory()->grouped()->consumerIndividual()->create();

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    expect($clone)
        ->toBeInstanceOf(Application::class)
        ->source_application_id->toBe($application->id);
});

it('can clone application without duplicates', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    expect(Person::where('application_id', $clone->id)->count())->toBe(1);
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

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    Event::assertDispatched(Cloned::class, function (Cloned $e) use ($application) {
        return $e->eventName === 'run.clone'
            && $e->application->is($application);
    });

    expect($clone)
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

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    $clonedApplication = Application::query()
        ->with('people.parentParts.kind')
        ->withCount('businesses', 'people', 'parts')
        ->find($clone->id);

    expect($clonedApplication)
        ->businesses_count->toBe(1)
        ->people_count->toBe(3)
        ->parts_count->toBe(4);
});

it('throws AuthorizationException when the authenticated user cannot access the application', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->owned()->consumerIndividual()->create();

    $unauthorisedUser = $this->resolveActor('user');
    Passport::actingAs($unauthorisedUser);

    app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $unauthorisedUser,
    );

    Event::assertNotDispatched(Cloned::class);
})->throws(AuthorizationException::class);

it('throws CloneException when relationship cloning fails', function () {
    Event::fake(Cloned::class);

    $application = Application::factory()->grouped()->consumerIndividual()->create();

    app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    Event::assertNotDispatched(Cloned::class);
})->throws(CloneException::class)->skip('Covered once DB::transaction rollback is testable in GREEN');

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

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    $clonedApplication = Application::query()
        ->with('people.parentParts.kind')
        ->withCount('businesses', 'people', 'parts')
        ->find($clone->id);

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

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $this->actor,
    );

    $cloned = Application::find($clone->id);

    expect($cloned)
        ->people->first()->individual_id->not->toBeNull()
        ->people->first()->individual_id->toBe($application->people->first()->individual_id)
        ->businesses->first()->organisation->not->toBeNull()
        ->businesses->first()->organisation_id->toBe($application->businesses->first()->organisation_id);
});
