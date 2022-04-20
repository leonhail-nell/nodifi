<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\FactoryHelpers;

$factory->define(Application::class, function (Faker $faker) {
    return [
        'guid' => $faker->uuid,
        'group_id' => factory(Group::class),
        'owner_user_id' => null,
    ];
});

$factory->state(Application::class, 'guest', function () {
    return [
        'owner_user_id' => null,
    ];
});

$factory->state(Application::class, 'owned', function () {
    return [
        'owner_user_id' => FactoryHelpers::factory('users')->state('active'),
    ];
});

$factory->state(Application::class, 'grouped', function () {
    return [
        'group_id' => FactoryHelpers::factory('groups'),
    ];
});

$factory
    ->state(Application::class, 'draft', fn () => [
        'archived_at' => null,
    ])
    ->afterCreatingState(Application::class, 'draft', function (Application $application) {
        $application->sub()->create();
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'submitted', fn () => [
        'archived_at' => null,
    ])
    ->afterCreatingState(Application::class, 'submitted', function (Application $application) {
        $application->sub()->save(FactoryHelpers::factory('subs')->state('submitted')->make());
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'settled', fn () => [
        'archived_at' => null,
    ])
    ->afterCreatingState(Application::class, 'settled', function (Application $application) {
        $application->sub()->save(FactoryHelpers::factory('subs')->state('settled')->make());
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'lost', fn () => [
        'archived_at' => null,
    ])
    ->afterCreatingState(Application::class, 'lost', function (Application $application) {
        $application->sub()->save(FactoryHelpers::factory('subs')->state('lost')->make());
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'archived', fn () => [
        'archived_at' => Date::now(),
    ])
    ->afterCreatingState(Application::class, 'archived', function (Application $application) {
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'scenario', fn () => [
        'archived_at' => null,
    ])
    ->afterCreatingState(Application::class, 'scenario', function (Application $application) {
        $application->sub()->save(FactoryHelpers::factory('subs')->state('scenario')->make());
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'with-address', fn () => [])
    ->afterCreatingState(Application::class, 'with-address', function (Application $application) {
        $application->addresses()->save(
            FactoryHelpers::factory('addresses')->make()
        );
    });

$factory
    ->state(Application::class, 'with-loan', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan', function (Application $application) {
        $application->loan()->create();
    });

$factory
    ->state(Application::class, 'where-is-barney', fn () => [
        'archived_at' => null,
    ])
    ->afterCreatingState(Application::class, 'where-is-barney', function (Application $application) {
        $application->sub()->create();
        $application->leads()->save(FactoryHelpers::factory('leads')->make([
            'name' => 'Barney Rubble',
            'person_1_first_name' => 'Barney',
            'person_1_last_name' => 'Barneyson',
        ]));
        $application->businesses()->save(FactoryHelpers::factory('businesses')->make([
            'business_legal_name' => 'Barnacle Barney and Sons',
            'registered_business_name' => 'Barney Barnacle Pty Ltd',
        ]));
        $application->people()->save(FactoryHelpers::factory('people')->make([
            'first_name' => 'Barney',
            'last_name' => 'Stinson',
        ]));
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'consumer-individual', function () {
        return [
            'group_id' => Resources::getModel('groups')->first(),
        ];
    })
    ->afterCreatingState(Application::class, 'consumer-individual', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            FactoryHelpers::factory('loans')->state('consumer-individual')->make()
        );

        /** @var \App\Models\Application\Person $person */
        $person = $application->people()->save(
            FactoryHelpers::factory('people')->state('consumer-individual')->make()
        );

        /** @var \App\Models\Application\Address $address */
        $address = $application->addresses()->save(
            FactoryHelpers::factory('addresses')->make()
        );

        $part = $application->parts()->save(
            FactoryHelpers::factory('parts')->state('consumer-individual')->make()
        );

        $part->parent()->associate($loan);
        $part->child()->associate($person);
        $part->save();

        /** @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = $application->occupancies()->save(
            FactoryHelpers::factory('occupancies')->state('current')->make()
        );

        $occupancy->address()->associate($address);
        $occupancy->person()->associate($person);
        $occupancy->save();

        /** @var \App\Models\Application\Income $income */
        $income = $application->incomes()->save(
            FactoryHelpers::factory('incomes')->state('consumer-individual')->make()
        );

        $income->people()->attach($person);
        $income->save();

        $application->purchases()->save(
            FactoryHelpers::factory('purchases')->state('consumer-individual')->make()
        );

        $application->box()->save(
            FactoryHelpers::factory('boxes')->make()
        );

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });
