<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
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
        'target' => null,
        'status' => $faker->randomElement(config('values.application_statuses')),
        'stage' => $faker->randomElement(config('values.application_stages')),
    ];
});

$factory->state(Application::class, 'guest', function () {
    return [
        'owner_user_id' => null,
    ];
});

$factory->state(Application::class, 'ungrouped', [
    'group_id' => null,
]);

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

$factory->state(Application::class, 'target-lender', [
    'target' => ApplicationTarget::lender(),
    'status' => ApplicationStatus::draft(),
    'stage'  => ApplicationStage::active(),
]);

$factory->state(Application::class, 'target-assister', [
    'target' => ApplicationTarget::assister(),
    'status' => ApplicationStatus::draft(),
    'stage'  => ApplicationStage::active(),
]);

$factory
    ->state(Application::class, 'review', fn () => [])
    ->afterCreatingState(Application::class, 'review', function (Application $application) {
        $application->status = ApplicationStatus::review();
        $application->save();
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
    ->state(Application::class, 'with-addresses', fn () => [])
    ->afterCreatingState(Application::class, 'with-addresses', function (Application $application) {
        $application->addresses()->save(
            FactoryHelpers::factory('addresses')->make()
        );
    });

$factory
    ->state(Application::class, 'with-assets', fn () => [])
    ->afterCreatingState(Application::class, 'with-assets', function (Application $application) {
        $application->assets()->save(
            FactoryHelpers::factory('assets')->make()
        );
    });

$factory
    ->state(Application::class, 'with-box', fn () => [])
    ->afterCreatingState(Application::class, 'with-box', function (Application $application) {
        $application->box()->save(
            FactoryHelpers::factory('boxes')->make()
        );
    });

$factory
    ->state(Application::class, 'with-businesses', fn () => [])
    ->afterCreatingState(Application::class, 'with-businesses', function (Application $application) {
        $application->businesses()->save(
            FactoryHelpers::factory('businesses')->make()
        );
    });

$factory
    ->state(Application::class, 'with-expenses', fn () => [])
    ->afterCreatingState(Application::class, 'with-expenses', function (Application $application) {
        $application->expenses()->save(
            FactoryHelpers::factory('expenses')->make()
        );
    });

$factory
    ->state(Application::class, 'with-incomes', fn () => [])
    ->afterCreatingState(Application::class, 'with-incomes', function (Application $application) {
        $application->incomes()->save(
            FactoryHelpers::factory('incomes')->make()
        );
    });

$factory
    ->state(Application::class, 'with-liabilities', fn () => [])
    ->afterCreatingState(Application::class, 'with-liabilities', function (Application $application) {
        $application->liabilities()->save(
            FactoryHelpers::factory('liabilities')->make()
        );
    });

$factory
    ->state(Application::class, 'with-loan', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan', function (Application $application) {
        $application->loan()->create();
    });

$factory
    ->state(Application::class, 'with-occupancies', fn () => [])
    ->afterCreatingState(Application::class, 'with-occupancies', function (Application $application) {
        $application->occupancies()->save(
            FactoryHelpers::factory('occupancies')->make()
        );
    });

$factory
    ->state(Application::class, 'with-parts', fn () => [])
    ->afterCreatingState(Application::class, 'with-parts', function (Application $application) {
        $application->parts()->save(
            FactoryHelpers::factory('parts')->make()
        );
    });

$factory
    ->state(Application::class, 'with-people', fn () => [])
    ->afterCreatingState(Application::class, 'with-people', function (Application $application) {
        $application->people()->save(
            FactoryHelpers::factory('people')->make()
        );
    });

$factory
    ->state(Application::class, 'with-purchases', fn () => [])
    ->afterCreatingState(Application::class, 'with-purchases', function (Application $application) {
        $application->purchases()->save(
            FactoryHelpers::factory('purchases')->make()
        );
    });

$factory
    ->state(Application::class, 'with-references', fn () => [])
    ->afterCreatingState(Application::class, 'with-references', function (Application $application) {
        $application->references()->save(
            FactoryHelpers::factory('references')->make()
        );
    });

$factory
    ->state(Application::class, 'with-bid', fn () => [])
    ->afterCreatingState(Application::class, 'with-bid', function (Application $application) {
        $application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );
    });

$factory
    ->state(Application::class, 'with-bidLenders', fn () => [])
    ->afterCreatingState(Application::class, 'with-bidLenders', function (Application $application) {
        $application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        )->bidLenders()->save(
            FactoryHelpers::factory('bid-lenders')->make()
        );
    });

$factory
    ->state(Application::class, 'with-leads', fn () => [])
    ->afterCreatingState(Application::class, 'with-leads', function (Application $application) {
        $application->leads()->save(
            FactoryHelpers::factory('leads')->make()
        );
    });

$factory
    ->state(Application::class, 'with-lenderSubmissions', fn () => [])
    ->afterCreatingState(Application::class, 'with-lenderSubmissions', function (Application $application) {
        $application->lenderSubmissions()->save(
            FactoryHelpers::factory('lender-submissions')->make()
        );
    });

$factory
    ->state(Application::class, 'with-inactive-lenderSubmissions-now-finance', fn () => [])
    ->afterCreatingState(Application::class, 'with-inactive-lenderSubmissions-now-finance', function (Application $application) {
        $application->lenderSubmissions()->save(
            FactoryHelpers::factory('lender-submissions')->state('inactive-lender-now-finance')->make()
        );
    });

$factory
    ->state(Application::class, 'with-active-lenderSubmissions-now-finance', fn () => [])
    ->afterCreatingState(Application::class, 'with-active-lenderSubmissions-now-finance', function (Application $application) {
        $application->lenderSubmissions()->save(
            FactoryHelpers::factory('lender-submissions')->state('active-lender-now-finance')->make()
        );
    });

$factory
    ->state(Application::class, 'with-active-lenderSubmissions-not-now-finance', fn () => [])
    ->afterCreatingState(Application::class, 'with-active-lenderSubmissions-not-now-finance', function (Application $application) {
        $application->lenderSubmissions()->save(
            FactoryHelpers::factory('lender-submissions')->state('active-lender-not-now-finance')->make()
        );
    });

$factory
    ->state(Application::class, 'with-active-lenderSubmissions-snow-capital', fn () => [])
    ->afterCreatingState(Application::class, 'with-active-lenderSubmissions-snow-capital', function (Application $application) {
        $application->lenderSubmissions()->save(
            FactoryHelpers::factory('lender-submissions')->state('active-lender-snow-capital')->make()
        );
    });

$factory
    ->state(Application::class, 'with-assisterSubmissions', fn () => [])
    ->afterCreatingState(Application::class, 'with-assisterSubmissions', function (Application $application) {
        $application->assisterSubmissions()->save(
            FactoryHelpers::factory('assister-submissions')->make()
        );
    });
    
$factory
    ->state(Application::class, 'with-set-opportunity-id-active-assisterSubmissions', fn () => [])
    ->afterCreatingState(Application::class, 'with-set-opportunity-id-active-assisterSubmissions', function (Application $application) {
        $application->assisterSubmissions()->save(
            FactoryHelpers::factory('assister-submissions')->states(['active','set-sf-opportunity-id'])->make()
        );
    });

$factory
    ->state(Application::class, 'with-loan-selected-lender-now-finance', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan-selected-lender-now-finance', function (Application $application) {
        $application->loan()->save(
            FactoryHelpers::factory('loans')->make([
                'selected_lender_quote_algorithm_slug' => 'api-personal-now-finance',
            ])
        );
    });

$factory
    ->state(Application::class, 'with-loan-selected-lender-society-one', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan-selected-lender-society-one', function (Application $application) {
        $application->loan()->save(
            FactoryHelpers::factory('loans')->make([
                'selected_lender_quote_algorithm_slug' => 'api-personal-society-one',
            ])
        );
    });

$factory
    ->state(Application::class, 'with-flowStatuses', fn () => [])
    ->afterCreatingState(Application::class, 'with-flowStatuses', function (Application $application) {
        $application->flowStatuses()->save(
            FactoryHelpers::factory('flow-statuses')->make()
        );
    });

$factory
    ->state(Application::class, 'with-flowStatuses-marketing-flow', fn () => [])
    ->afterCreatingState(Application::class, 'with-flowStatuses-marketing-flow', function (Application $application) {
        $flowStatus = $application->flowStatuses()->save(
            FactoryHelpers::factory('flow-statuses')->make()
        );
        $flowStatus->flow()->associate(
            FactoryHelpers::factory('flows')->states('flow-marketing')->create()
        )->save();
    });

$factory
    ->state(Application::class, 'with-flowStatuses-invite-flow-tag', fn () => [])
    ->afterCreatingState(Application::class, 'with-flowStatuses-invite-flow-tag', function (Application $application) {
        $flowStatus = $application->flowStatuses()->save(
            FactoryHelpers::factory('flow-statuses')->make()
        );
        $flowStatus->flow()->associate(
            FactoryHelpers::factory('flows')->states('b2c-consumer-flow-with-tag')->create()
        )->save();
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
