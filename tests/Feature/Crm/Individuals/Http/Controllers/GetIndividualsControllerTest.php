<?php

declare(strict_types=1);

use App\Crm\Enums\ListViewOption;
use App\Crm\Individuals\Http\Controllers\GetIndividualsController;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);

    actingAs($this->broker);

    Date::setTestNow('2025-01-01');

    $this->individual1 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Thomas',
            'middle_name' => 'James',
            'preferred_name' => null,
            'last_name' => 'Miller',
            'phone' => AustralianPhoneNumber::make('0400 123 456'),
            'email' => 'thomas.miller@individual.test',
            'date_of_birth' => Date::create(2006, 1, 13),
        ]);

    Date::setTestNow('2025-02-01');

    $this->individual2 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'preferred_name' => null,
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('0400 789 101'),
            'email' => 'john.smith@individual.test',
            'date_of_birth' => Date::create(1999, 4, 28),
        ]);

    Date::setTestNow('2025-03-01');

    $this->individual3 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'first_name' => 'Geraldine',
            'middle_name' => 'Tracy',
            'preferred_name' => null,
            'last_name' => 'Willow',
            'phone' => AustralianPhoneNumber::make('0400 112 131'),
            'email' => 'geraldine.willow@individual.test',
            'date_of_birth' => Date::create(2005, 10, 11),
        ]);

    Date::setTestNow('2025-04-01');

    $this->individual4 = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->archived()
        ->create([
            'first_name' => 'Alice',
            'middle_name' => 'Denise',
            'preferred_name' => null,
            'last_name' => 'Harper',
            'phone' => AustralianPhoneNumber::make('0400 415 161'),
            'email' => 'alice.harper@individual.test',
            'date_of_birth' => Date::create(1978, 6, 2),
        ]);

    Date::setTestNow();
});

describe(GetIndividualsController::class, function () {
    it('loads with a default view', function () {
        getJson(uri: route('api.v2.individuals.index'))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('name', 'Geraldine Tracy Willow')
                    ->where('phone', '0400 112 131')
                    ->where('email', 'geraldine.willow@individual.test')
                    ->has('createdAt')
                    ->has('updatedAt')
                    ->where('totalApplications', 0)
                    ->where('applicationsWon', 0)
                    ->where('isArchived', false))
                ->has('data.1', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('name', 'John King Smith')
                    ->where('phone', '0400 789 101')
                    ->where('email', 'john.smith@individual.test')
                    ->has('createdAt')
                    ->has('updatedAt')
                    ->where('totalApplications', 0)
                    ->where('applicationsWon', 0)
                    ->where('isArchived', false))
                ->has('data.2', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('name', 'Thomas James Miller')
                    ->where('phone', '0400 123 456')
                    ->where('email', 'thomas.miller@individual.test')
                    ->has('createdAt')
                    ->has('updatedAt')
                    ->where('totalApplications', 0)
                    ->where('applicationsWon', 0)
                    ->where('isArchived', false))
                ->etc()
            );
    });

    it('sorts the individual view by ascending name order', function () {
        getJson(uri: route('api.v2.individuals.index'))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 3)
                ->where('data.0.name', 'Geraldine Tracy Willow')
                ->where('data.1.name', 'John King Smith')
                ->where('data.2.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('can show archived individuals', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'showArchived' => true,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 4)
                ->where('data.0.name', 'Alice Denise Harper')
                ->where('data.1.name', 'Geraldine Tracy Willow')
                ->where('data.2.name', 'John King Smith')
                ->where('data.3.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('can filter for individuals created after a certain date', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'createdFrom' => '2025-03-01',
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->where('data.0.name', 'Geraldine Tracy Willow')
                ->etc()
            );
    });

    it('can filter for individuals created before a certain date', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'createdTo' => '2025-02-28',
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.name', 'John King Smith')
                ->where('data.1.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('can filter for individuals created between certain dates', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'createdFrom' => '2025-02-01',
            'createdTo' => '2025-03-31',
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.name', 'Geraldine Tracy Willow')
                ->where('data.1.name', 'John King Smith')
                ->etc()
            );
    });

    it('can filter for individuals by first name', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'filter' => 'Mi',
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.name', 'John King Smith')
                ->where('data.1.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('can filter for individuals by last name', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'filter' => 'will',
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->where('data.0.name', 'Geraldine Tracy Willow')
                ->etc()
            );
    });

    it('can filter for individuals by middle name', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'filter' => 'ame',
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->where('data.0.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('can filter for individuals by phone number', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'filter' => '112',
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->where('data.0.name', 'Geraldine Tracy Willow')
                ->etc()
            );
    });

    it('can filter for individuals by email', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'filter' => '@individual.test',
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 3)
                ->where('data.0.name', 'Geraldine Tracy Willow')
                ->where('data.1.name', 'John King Smith')
                ->where('data.2.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('can filter archived individuals', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'filter' => 'Harper',
            'showArchived' => true,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->where('data.0.name', 'Alice Denise Harper')
                ->etc()
            );
    });

    it('does not show individuals from other broker groups', function () {
        $otherGroup = Group::factory()->newcrm()->create();

        Individual::factory()
            ->ownedByBrokerGroup($otherGroup)
            ->create(['first_name' => 'External', 'last_name' => 'Person']);

        getJson(uri: route('api.v2.individuals.index'))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 3)
                ->etc()
            );
    });

    it('returns recently viewed individuals ordered by last viewed', function () {
        Date::setTestNow('2025-06-01 10:00:00');

        $individuals = Individual::query()
            ->whereIn('first_name', ['Thomas', 'Geraldine'])
            ->get();

        activity()
            ->causedBy($this->broker)
            ->performedOn($individuals->firstWhere('first_name', 'Thomas'))
            ->event('viewed')
            ->log('viewed');

        Date::setTestNow('2025-06-01 11:00:00');

        activity()
            ->causedBy($this->broker)
            ->performedOn($individuals->firstWhere('first_name', 'Geraldine'))
            ->event('viewed')
            ->log('viewed');

        getJson(uri: route('api.v2.individuals.index', [
            'view' => ListViewOption::RecentlyViewed->value,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.name', 'Geraldine Tracy Willow')
                ->where('data.1.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('returns an empty result for recently viewed when no activity exists', function () {
        Date::setTestNow('2025-06-01');

        getJson(uri: route('api.v2.individuals.index', [
            'view' => ListViewOption::RecentlyViewed->value,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 0)
                ->etc()
            );
    });

    it('supports pagination', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'per_page' => 2,
            'page' => 1,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('meta.current_page', 1)
                ->where('meta.per_page', 2)
                ->etc()
            );
    });

    it('returns only individuals with active introducer users when using all introducers view', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->introducer()
            ->active()
            ->create();

        $introducerUser
            ->defaultGroup()
            ->associate($introducerGroup)
            ->save();

        $this->individual1->introducerUsers()->attach($introducerUser);

        getJson(uri: route('api.v2.individuals.index', [
            'view' => ListViewOption::AllIntroducers->value,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->where('data.0.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('excludes individuals whose introducer user is inactive', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $activeIntroducerUser = User::factory()
            ->introducer()
            ->active()
            ->create();

        $activeIntroducerUser
            ->defaultGroup()
            ->associate($introducerGroup)
            ->save();

        $inactiveIntroducerUser = User::factory()
            ->introducer()
            ->inactive()
            ->create();

        $inactiveIntroducerUser->defaultGroup()->associate($introducerGroup)->save();

        $this->individual1->introducerUsers()->attach($activeIntroducerUser);
        $this->individual2->introducerUsers()->attach($inactiveIntroducerUser);

        getJson(uri: route('api.v2.individuals.index', [
            'view' => ListViewOption::AllIntroducers->value,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->where('data.0.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('excludes individuals whose introducer user has an inactive default group', function () {
        $activeGroup = Group::factory()
            ->introducer()
            ->create();

        $inactiveGroup = Group::factory()
            ->introducer()
            ->create();

        $inactiveGroup->update(['active' => false]);

        $introducerWithActiveGroup = User::factory()
            ->introducer()
            ->active()
            ->create();

        $introducerWithActiveGroup
            ->defaultGroup()
            ->associate($activeGroup)
            ->save();

        $introducerWithInactiveGroup = User::factory()
            ->introducer()
            ->active()
            ->create();

        $introducerWithInactiveGroup->defaultGroup()->associate($inactiveGroup)->save();

        $this->individual1->introducerUsers()->attach($introducerWithActiveGroup);
        $this->individual2->introducerUsers()->attach($introducerWithInactiveGroup);

        getJson(uri: route('api.v2.individuals.index', [
            'view' => ListViewOption::AllIntroducers->value,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->where('data.0.name', 'Thomas James Miller')
                ->etc()
            );
    });

    it('returns an empty result for all introducers when no individuals have introducer users', function () {
        getJson(uri: route('api.v2.individuals.index', [
            'view' => ListViewOption::AllIntroducers->value,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 0)
                ->etc()
            );
    });

    it('sorts the all introducers view by ascending name order', function () {
        $introducerGroup = Group::factory()
            ->introducer()
            ->create();

        $introducerUser = User::factory()
            ->introducer()
            ->active()
            ->create();

        $introducerUser
            ->defaultGroup()
            ->associate($introducerGroup)
            ->save();

        $this->individual1->introducerUsers()->attach($introducerUser);
        $this->individual2->introducerUsers()->attach($introducerUser);
        $this->individual3->introducerUsers()->attach($introducerUser);

        getJson(uri: route('api.v2.individuals.index', [
            'view' => ListViewOption::AllIntroducers->value,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 3)
                ->where('data.0.name', 'Geraldine Tracy Willow')
                ->where('data.1.name', 'John King Smith')
                ->where('data.2.name', 'Thomas James Miller')
                ->etc()
            );
    });
});

it('sorts by name descending', function () {
    getJson(uri: route('api.v2.individuals.index', [
        'sort' => 'name',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Thomas James Miller')
            ->where('data.1.name', 'John King Smith')
            ->where('data.2.name', 'Geraldine Tracy Willow')
            ->etc()
        );
});

it('sorts by name ascending', function () {
    getJson(uri: route('api.v2.individuals.index', [
        'sort' => 'name',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Geraldine Tracy Willow')
            ->where('data.1.name', 'John King Smith')
            ->where('data.2.name', 'Thomas James Miller')
            ->etc()
        );
});

it('sorts by email ascending', function () {
    getJson(uri: route('api.v2.individuals.index', [
        'sort' => 'email',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.email', 'geraldine.willow@individual.test')
            ->where('data.1.email', 'john.smith@individual.test')
            ->where('data.2.email', 'thomas.miller@individual.test')
            ->etc()
        );
});

it('sorts by email descending', function () {
    getJson(uri: route('api.v2.individuals.index', [
        'sort' => 'email',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.email', 'thomas.miller@individual.test')
            ->where('data.1.email', 'john.smith@individual.test')
            ->where('data.2.email', 'geraldine.willow@individual.test')
            ->etc()
        );
});

it('sorts by created_at ascending', function () {
    getJson(uri: route('api.v2.individuals.index', [
        'sort' => 'created_at',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Thomas James Miller')
            ->where('data.1.name', 'John King Smith')
            ->where('data.2.name', 'Geraldine Tracy Willow')
            ->etc()
        );
});

it('sorts by created_at descending', function () {
    getJson(uri: route('api.v2.individuals.index', [
        'sort' => 'created_at',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 3)
            ->where('data.0.name', 'Geraldine Tracy Willow')
            ->where('data.1.name', 'John King Smith')
            ->where('data.2.name', 'Thomas James Miller')
            ->etc()
        );
});

it('sorting is additive to view filtering', function () {
    getJson(uri: route('api.v2.individuals.index', [
        'view' => ListViewOption::UpcomingBirthdays->value,
        'sort' => 'email',
        'order' => 1,
        'showArchived' => true,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 4)
            ->where('data.0.email', 'alice.harper@individual.test')
            ->where('data.1.email', 'geraldine.willow@individual.test')
            ->where('data.2.email', 'john.smith@individual.test')
            ->where('data.3.email', 'thomas.miller@individual.test')
            ->etc()
        );
});

it('rejects invalid sort fields', function () {
    getJson(uri: route('api.v2.individuals.index', [
        'sort' => 'invalid_field',
        'order' => 1,
    ]))
        ->assertUnprocessable();
});

it('requires order when sort is provided', function () {
    getJson(uri: route('api.v2.individuals.index', [
        'sort' => 'name',
    ]))
        ->assertUnprocessable();
});
