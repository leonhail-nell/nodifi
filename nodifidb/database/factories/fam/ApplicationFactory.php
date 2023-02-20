<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Box;
use App\Models\Application\Business;
use App\Models\Application\Commitment;
use App\Models\Application\Expense;
use App\Models\Application\Group;
use App\Models\Application\Income;
use App\Models\Application\Lead;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use App\Models\Application\Sub;
use App\Models\Application\Term;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\User;
use Faker\Generator as Faker;
use Illuminate\Support\Facades\Date;

$factory->define(Application::class, fn (Faker $faker) => [
    'guid' => $faker->uuid(),
    'group_id' => factory(Group::class)->state('can-own-applications'),
    'owner_user_id' => null,
    'target' => null,
    'status' => $faker->randomElement(config('values.application_statuses')),
    'stage' => $faker->randomElement(config('values.application_stages')),
    'archived_at' => null,
    'credit_officer_user_id' => null,
]);

$factory->state(Application::class, 'guest', fn () => [
    'owner_user_id' => null,
]);

$factory->state(Application::class, 'ungrouped', fn () => [
    'group_id' => null,
]);

$factory->state(Application::class, 'owned', fn () => [
    'owner_user_id' => factory(User::class)->state('active'),
]);

$factory->state(Application::class, 'grouped', fn () => [
    'group_id' => factory(Group::class)->state('can-own-applications'),
]);

$factory->state(Application::class, 'app-summary', fn () => [
    'credit_officer_name' => 'Test Credit Officer Name',
    'settlement_officer_name' => 'Test Settlement Officer Name',
    'settlement_date' => '2022-07-23',
    'approval_date' => '2022-08-23',
    'submitted_to_assister_date' => '2022-08-23',
    'submitted_to_lender_date' => '2022-08-19',
    'approval_condition' => 'Approved',
    'settlement_docs_req' => 'Documents Settled',
    'updated_at' => '2022-08-25 06:05:38',
]);

$factory->state(Application::class, 'target-lender', fn () => [
    'target' => ApplicationTarget::lender(),
    'status' => ApplicationStatus::draft(),
    'stage' => ApplicationStage::active(),
]);

$factory->state(Application::class, 'target-assister', fn () => [
    'target' => ApplicationTarget::assister(),
    'status' => ApplicationStatus::draft(),
    'stage' => ApplicationStage::active(),
]);

$factory->state(Application::class, 'target-other', fn () => [
    'target' => ApplicationTarget::other(),
    'status' => ApplicationStatus::draft(),
    'stage' => ApplicationStage::active(),
]);

$factory->state(Application::class, 'target-none', fn () => [
    'target' => null,
    'status' => ApplicationStatus::draft(),
    'stage' => ApplicationStage::active(),
]);

$factory
    ->state(Application::class, 'review', fn () => [])
    ->afterCreatingState(Application::class, 'review', function (Application $application) {
        $application->status = ApplicationStatus::review();
        $application->save();
    });

$factory
    ->state(Application::class, 'draft', fn () => [])
    ->afterCreatingState(Application::class, 'draft', function (Application $application) {
        $application->sub()->create();
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'submitted', fn () => [])
    ->afterCreatingState(Application::class, 'submitted', function (Application $application) {
        $application->sub()->save(factory(Sub::class)->state('submitted')->make());
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'settled', fn () => [])
    ->afterCreatingState(Application::class, 'settled', function (Application $application) {
        $application->sub()->save(factory(Sub::class)->state('settled')->make());
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'lost', fn () => [])
    ->afterCreatingState(Application::class, 'lost', function (Application $application) {
        $application->sub()->save(factory(Sub::class)->state('lost')->make());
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
    ->state(Application::class, 'scenario', fn () => [])
    ->afterCreatingState(Application::class, 'scenario', function (Application $application) {
        $application->sub()->save(factory(Sub::class)->state('scenario')->make());
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'with-addresses', fn () => [])
    ->afterCreatingState(Application::class, 'with-addresses', function (Application $application) {
        $application->addresses()->save(
            factory(Address::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-assets', fn () => [])
    ->afterCreatingState(Application::class, 'with-assets', function (Application $application) {
        $application->assets()->save(
            factory(Asset::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-box', fn () => [])
    ->afterCreatingState(Application::class, 'with-box', function (Application $application) {
        $application->box()->save(
            factory(Box::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-businesses', fn () => [])
    ->afterCreatingState(Application::class, 'with-businesses', function (Application $application) {
        $application->businesses()->save(
            factory(Business::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-expenses', fn () => [])
    ->afterCreatingState(Application::class, 'with-expenses', function (Application $application) {
        $application->expenses()->save(
            factory(Expense::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-incomes', fn () => [])
    ->afterCreatingState(Application::class, 'with-incomes', function (Application $application) {
        $application->incomes()->save(
            factory(Income::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-liabilities', fn () => [])
    ->afterCreatingState(Application::class, 'with-liabilities', function (Application $application) {
        $application->liabilities()->save(
            factory(Liability::class)->make()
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
            factory(Occupancy::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-parts', fn () => [])
    ->afterCreatingState(Application::class, 'with-parts', function (Application $application) {
        $application->parts()->save(
            factory(Part::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-people', fn () => [])
    ->afterCreatingState(Application::class, 'with-people', function (Application $application) {
        $application->people()->save(
            factory(Person::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-purchases', fn () => [])
    ->afterCreatingState(Application::class, 'with-purchases', function (Application $application) {
        $application->purchases()->save(
            factory(Purchase::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-references', fn () => [])
    ->afterCreatingState(Application::class, 'with-references', function (Application $application) {
        $application->references()->save(
            factory(Reference::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-bid', fn () => [])
    ->afterCreatingState(Application::class, 'with-bid', function (Application $application) {
        $application->bid()->save(
            factory(Bid::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-bidLenders', fn () => [])
    ->afterCreatingState(Application::class, 'with-bidLenders', function (Application $application) {
        $application->bid()->save(
            factory(Bid::class)->make()
        )->bidLenders()->save(
            factory(BidLender::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-leads', fn () => [])
    ->afterCreatingState(Application::class, 'with-leads', function (Application $application) {
        $application->leads()->save(
            factory(Lead::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-lenderSubmissions', fn () => [])
    ->afterCreatingState(Application::class, 'with-lenderSubmissions', function (Application $application) {
        $application->lenderSubmissions()->save(
            factory(LenderSubmission::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-commitments', fn () => [])
    ->afterCreatingState(Application::class, 'with-commitments', function (Application $application) {
        $commitment = $application->commitments()->save(
            factory(Commitment::class)->make([
                'committer_user_id' => $application->owner_user_id,
                'application_id' => $application->id,
            ])
        );

        $commitment->terms()->sync(Term::all());
    });

$factory
    ->state(Application::class, 'with-inactive-lenderSubmissions-now-finance', fn () => [])
    ->afterCreatingState(Application::class, 'with-inactive-lenderSubmissions-now-finance', function (Application $application) {
        $application->lenderSubmissions()->save(
            factory(LenderSubmission::class)->state('inactive-lender-now-finance')->make()
        );
    });

$factory
    ->state(Application::class, 'with-active-lenderSubmissions-now-finance', fn () => [])
    ->afterCreatingState(Application::class, 'with-active-lenderSubmissions-now-finance', function (Application $application) {
        $application->lenderSubmissions()->save(
            factory(LenderSubmission::class)->state('active-lender-now-finance')->make()
        );
    });

$factory
    ->state(Application::class, 'with-active-lenderSubmissions-not-now-finance', fn () => [])
    ->afterCreatingState(Application::class, 'with-active-lenderSubmissions-not-now-finance', function (Application $application) {
        $application->lenderSubmissions()->save(
            factory(LenderSubmission::class)->state('active-lender-not-now-finance')->make()
        );
    });

$factory
    ->state(Application::class, 'with-active-lenderSubmissions-snow-capital', fn () => [])
    ->afterCreatingState(Application::class, 'with-active-lenderSubmissions-snow-capital', function (Application $application) {
        $application->lenderSubmissions()->save(
            factory(LenderSubmission::class)->state('active-lender-snow-capital')->make()
        );
    });

$factory
    ->state(Application::class, 'with-assisterSubmissions', fn () => [])
    ->afterCreatingState(Application::class, 'with-assisterSubmissions', function (Application $application) {
        $application->assisterSubmissions()->save(
            factory(AssisterSubmission::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-set-opportunity-id-active-assisterSubmissions', fn () => [])
    ->afterCreatingState(Application::class, 'with-set-opportunity-id-active-assisterSubmissions', function (Application $application) {
        $application->assisterSubmissions()->save(
            factory(AssisterSubmission::class)->states(['active', 'set-sf-opportunity-id'])->make()
        );
    });

$factory
    ->state(Application::class, 'with-loan-selected-lender-now-finance', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan-selected-lender-now-finance', function (Application $application) {
        $application->loan()->save(
            factory(Loan::class)->make([
                'selected_lender_quote_algorithm_slug' => 'api-personal-now-finance',
            ])
        );
    });

$factory
    ->state(Application::class, 'with-loan-selected-lender-plenti', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan-selected-lender-plenti', function (Application $application) {
        $application->loan()->save(
            factory(Loan::class)->make([
                'selected_lender_quote_algorithm_slug' => 'api-personal-plenti',
            ])
        );
    });

$factory
    ->state(Application::class, 'with-loan-selected-lender-society-one', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan-selected-lender-society-one', function (Application $application) {
        $application->loan()->save(
            factory(Loan::class)->make([
                'selected_lender_quote_algorithm_slug' => 'api-personal-society-one',
            ])
        );
    });

$factory
    ->state(Application::class, 'with-loan-selected-lender-morris-asset', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan-selected-lender-morris-asset', function (Application $application) {
        $application->loan()->save(
            factory(Loan::class)->make([
                'selected_lender_quote_algorithm_slug' => 'nod-asset-morris',
            ])
        );
    });

$factory
    ->state(Application::class, 'with-loan-selected-lender-plenti-asset', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan-selected-lender-plenti-asset', function (Application $application) {
        $application->loan()->save(
            factory(Loan::class)->make([
                'selected_lender_quote_algorithm_slug' => 'nod-asset-plenti',
            ])
        );
    });

$factory
    ->state(Application::class, 'with-loan-selected-lender-plenti-personal', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan-selected-lender-plenti-personal', function (Application $application) {
        $application->loan()->save(
            factory(Loan::class)->make([
                'selected_lender_quote_algorithm_slug' => 'api-personal-plenti',
            ])
        );
    });

$factory
    ->state(Application::class, 'with-loan-selected-lender-pepper-consumer', fn () => [])
    ->afterCreatingState(Application::class, 'with-loan-selected-lender-pepper-consumer', function (Application $application) {
        $application->loan()->save(
            factory(Loan::class)->make([
                'selected_lender_quote_algorithm_slug' => 'nod-asset-pepper-consumer',
            ])
        );
    });

$factory
    ->state(Application::class, 'with-flowStatuses', fn () => [])
    ->afterCreatingState(Application::class, 'with-flowStatuses', function (Application $application) {
        $application->flowStatuses()->save(
            factory(FlowStatus::class)->make()
        );
    });

$factory
    ->state(Application::class, 'with-flowStatuses-marketing-flow', fn () => [])
    ->afterCreatingState(Application::class, 'with-flowStatuses-marketing-flow', function (Application $application) {
        $flowStatus = $application->flowStatuses()->save(
            factory(FlowStatus::class)->make()
        );
        $flowStatus->flow()->associate(
            factory(Flow::class)->states('flow-marketing')->create()
        )->save();
    });

$factory
    ->state(Application::class, 'with-flowStatuses-invite-flow-tag', fn () => [])
    ->afterCreatingState(Application::class, 'with-flowStatuses-invite-flow-tag', function (Application $application) {
        $flowStatus = $application->flowStatuses()->save(
            factory(FlowStatus::class)->make()
        );
        $flowStatus->flow()->associate(
            factory(Flow::class)->states('b2c-consumer-flow-with-tag')->create()
        )->save();
    });

$factory
    ->state(Application::class, 'with-tick-n-flick', fn () => [])
    ->afterCreatingState(Application::class, 'with-tick-n-flick', function (Application $application) {
        $application->leads()->save(factory(Lead::class)->states('tick-n-flick')->create());
    });

$factory
    ->state(Application::class, 'where-is-barney', fn () => [])
    ->afterCreatingState(Application::class, 'where-is-barney', function (Application $application) {
        $application->sub()->create();
        $application->leads()->save(factory(Lead::class)->make([
            'name' => 'Barney Rubble',
            'person_1_first_name' => 'Barney',
            'person_1_last_name' => 'Barneyson',
        ]));
        $application->businesses()->save(factory(Business::class)->make([
            'business_legal_name' => 'Barnacle Barney and Sons',
            'registered_business_name' => 'Barney Barnacle Pty Ltd',
        ]));
        $application->people()->save(factory(Person::class)->make([
            'first_name' => 'Barney',
            'last_name' => 'Stinson',
        ]));
        $application->users()->attach($application->owner_user_id);
    });

$factory
    ->state(Application::class, 'consumer-individual', fn () => [])
    ->afterCreatingState(Application::class, 'consumer-individual', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('consumer-individual')->make()
        );

        /** @var \App\Models\Application\Person $person */
        $person = $application->people()->save(
            factory(Person::class)->state('consumer-individual')->make()
        );

        $part = $application->parts()->save(
            factory(Part::class)->state('consumer-individual')->make()
        );

        $part->parent()->associate($loan);
        $part->child()->associate($person);
        $part->save();

        /** @var \App\Models\Application\Address $address */
        $address = $application->addresses()->save(
            factory(Address::class)->make()
        );

        /** @var \App\Models\Application\Occupancy $occupancy */
        $occupancy = $application->occupancies()->save(
            factory(Occupancy::class)->state('current')->make()
        );

        $occupancy->address()->associate($address);
        $occupancy->person()->associate($person);
        $occupancy->save();

        /** @var \App\Models\Application\Address $address2 */
        $address2 = $application->addresses()->save(
            factory(Address::class)->make()
        );

        /** @var \App\Models\Application\Occupancy $occupancy2 */
        $occupancy2 = $application->occupancies()->save(
            factory(Occupancy::class)->state('previous')->make()
        );

        $occupancy2->address()->associate($address2);
        $occupancy2->person()->associate($person);
        $occupancy2->save();

        /** @var \App\Models\Application\Income $income */
        $income = $application->incomes()->save(
            factory(Income::class)->state('consumer-individual')->make()
        );

        $income->people()->attach($person);
        $income->save();

        /** @var \App\Models\Application\Expense $expense3 */
        $expense = $application->expenses()->save(
            factory(Expense::class)->state('living-expenses')->make()
        );

        $expense->people()->attach($person);
        $expense->save();

        $application->purchases()->save(
            factory(Purchase::class)->state('motor-vehicle')->make()
        );

        $application->box()->save(
            factory(Box::class)->make()
        );

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'consumer-joint', fn () => [])
    ->afterCreatingState(Application::class, 'consumer-joint', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('consumer-joint')->make()
        );

        /** @var \App\Models\Application\Person $primaryPerson */
        $primaryPerson = $application->people()->save(
            factory(Person::class)->state('primary-person')->make()
        );

        /** @var \App\Models\Application\Part $partPriorityOne */
        $partPriorityOne = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $partPriorityOne->parent()->associate($loan);
        $partPriorityOne->child()->associate($primaryPerson);
        $partPriorityOne->save();

        /** @var \App\Models\Application\Person $secondaryPerson */
        $secondaryPerson = $application->people()->save(
            factory(Person::class)->state('secondary-person')->make()
        );

        /** @var \App\Models\Application\Part $partPriorityTwo */
        $partPriorityTwo = $application->parts()->save(
            factory(Part::class)->state('individual-priority-2')->make()
        );

        $partPriorityTwo->parent()->associate($loan);
        $partPriorityTwo->child()->associate($secondaryPerson);
        $partPriorityTwo->save();

        /** @var \App\Models\Application\Income $income1 */
        $income1 = $application->incomes()->save(
            factory(Income::class)->state('current-payg-employment')->make()
        );

        $income1->people()->attach($primaryPerson);
        $income1->save();

        /** @var \App\Models\Application\Income $income2 */
        $income2 = $application->incomes()->save(
            factory(Income::class)->state('secondary-superannuation')->make()
        );

        $income2->people()->attach($primaryPerson);
        $income2->save();

        /** @var \App\Models\Application\Income $income3 */
        $income3 = $application->incomes()->save(
            factory(Income::class)->state('current-self-employed')->make()
        );

        $income3->people()->attach($secondaryPerson);
        $income3->save();

        /** @var \App\Models\Application\Income $income4 */
        $income4 = $application->incomes()->save(
            factory(Income::class)->state('secondary-age-pension')->make()
        );

        $income4->people()->attach($secondaryPerson);
        $income4->save();

        /** @var \App\Models\Application\Income $income5 */
        $income5 = $application->incomes()->save(
            factory(Income::class)->state('secondary-workers-compensations')->make()
        );

        $income5->people()->attach($secondaryPerson);
        $income5->save();

        /** @var \App\Models\Application\Asset $asset1 */
        $asset1 = $application->assets()->save(
            factory(Asset::class)->state('investment-property')->make()
        );

        $asset1->people()->attach($primaryPerson);
        $asset1->save();

        /** @var \App\Models\Application\Asset $asset2 */
        $asset2 = $application->assets()->save(
            factory(Asset::class)->state('personal-account')->make()
        );

        $asset2->people()->attach($primaryPerson);
        $asset2->save();

        /** @var \App\Models\Application\Asset $asset3 */
        $asset3 = $application->assets()->save(
            factory(Asset::class)->state('owner-occupied')->make()
        );

        $asset3->people()->attach($primaryPerson);
        $asset3->save();

        /** @var \App\Models\Application\Liability $liability1 */
        $liability1 = $application->liabilities()->save(
            factory(Liability::class)->state('mortgage-investment')->make()
        );

        $liability1->people()->attach($primaryPerson);
        $liability1->people()->attach($secondaryPerson);
        $liability1->save();

        /** @var \App\Models\Application\Liability $liability2 */
        $liability2 = $application->liabilities()->save(
            factory(Liability::class)->state('credit-card')->make()
        );

        $liability2->people()->attach($primaryPerson);
        $liability2->save();

        /** @var \App\Models\Application\Expense $expense1 */
        $expense1 = $application->expenses()->save(
            factory(Expense::class)->state('mortgage-investment')->make()
        );

        $expense1->people()->attach($primaryPerson);
        $expense1->people()->attach($secondaryPerson);
        $expense1->liabilities()->attach($liability1);
        $expense1->save();

        /** @var \App\Models\Application\Expense $expense2 */
        $expense2 = $application->expenses()->save(
            factory(Expense::class)->state('credit-card')->make()
        );

        $expense2->people()->attach($primaryPerson);
        $expense2->liabilities()->attach($liability2);
        $expense2->save();

        /** @var \App\Models\Application\Expense $expense3 */
        $expense3 = $application->expenses()->save(
            factory(Expense::class)->state('living-expenses')->make()
        );

        $expense3->people()->attach($primaryPerson);
        $expense3->people()->attach($secondaryPerson);
        $expense3->save();

        /** @var \App\Models\Application\Expense $expense4 */
        $expense4 = $application->expenses()->save(
            factory(Expense::class)->state('fuel-card')->make()
        );

        $expense4->people()->attach($primaryPerson);
        $expense4->save();

        $application->purchases()->save(
            factory(Purchase::class)->state('motor-vehicle')->make()
        );

        $application->box()->save(
            factory(Box::class)->make()
        );

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'commercial-entity', fn () => [])
    ->afterCreatingState(Application::class, 'commercial-entity', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('commercial-entity')->make()
        );

        /** @var \App\Models\Application\Business $business1 */
        $business1 = $application->businesses()->save(
            factory(Business::class)->state('primary-company-business')->make()
        );

        $part1 = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $part1->parent()->associate($loan);
        $part1->child()->associate($business1);
        $part1->save();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part2 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part2->parent()->associate($business1);
        $part2->child()->associate($person1);
        $part2->save();

        /** @var \App\Models\Application\Person $person2 */
        $person2 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part3 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part3->parent()->associate($business1);
        $part3->child()->associate($person2);
        $part3->save();

        /** @var \App\Models\Application\Person $person3 */
        $person3 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part4 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part4->parent()->associate($business1);
        $part4->child()->associate($person3);
        $part4->save();

        /** @var \App\Models\Application\Income $income */
        $income = $application->incomes()->save(
            factory(Income::class)->state('current-payg-employment')->make()
        );

        $income->businesses()->attach($business1);
        $income->save();

        $application->purchases()->save(
            factory(Purchase::class)->make()
        );

        $application->box()->save(
            factory(Box::class)->make()
        );

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'commercial-individual', fn () => [])
    ->afterCreatingState(Application::class, 'commercial-individual', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('commercial-sole-trader')->make()
        );

        /** @var \App\Models\Application\Person $person1 */
        $person = $application->people()->save(
            factory(Person::class)->state('primary-person')->make()
        );

        $part = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $part->parent()->associate($loan);
        $part->child()->associate($person);
        $part->save();

        $application->purchases()->save(
            factory(Purchase::class)->make()
        );

        $application->box()->save(
            factory(Box::class)->make()
        );

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'consumer-individual-nbs', fn () => [])
    ->afterCreatingState(Application::class, 'consumer-individual-nbs', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('consumer-individual')->make()
        );

        /** @var \App\Models\Application\Person $primaryPerson */
        $primaryPerson = $application->people()->save(
            factory(Person::class)->state('primary-person')->make()
        );

        /** @var \App\Models\Application\Part $partPriorityOne */
        $partPriorityOne = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $partPriorityOne->parent()->associate($loan);
        $partPriorityOne->child()->associate($primaryPerson);
        $partPriorityOne->save();

        /** @var \App\Models\Application\Person $secondaryPerson */
        $secondaryPerson = $application->people()->save(
            factory(Person::class)->state('secondary-person')->make()
        );

        /** @var \App\Models\Application\Part $partPriorityTwo */
        $partPriorityTwo = $application->parts()->save(
            factory(Part::class)->state('individual-priority-2')->make()
        );

        $partPriorityTwo->parent()->associate($loan);
        $partPriorityTwo->child()->associate($secondaryPerson);
        $partPriorityTwo->save();

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'commercial-partnership', fn () => [])
    ->afterCreatingState(Application::class, 'commercial-partnership', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('commercial-partnership')->make()
        );

        /** @var \App\Models\Application\Business $business1 */
        $business1 = $application->businesses()->save(
            factory(Business::class)->state('primary-company-business')->make()
        );

        $part1 = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $part1->parent()->associate($loan);
        $part1->child()->associate($business1);
        $part1->save();

        /** @var \App\Models\Application\Business $business1 */
        $business2 = $application->businesses()->save(
            factory(Business::class)->state('commercial-company')->make()
        );

        $part2 = $application->parts()->save(
            factory(Part::class)->state('individual-priority-2')->make()
        );

        $part2->parent()->associate($loan);
        $part2->child()->associate($business2);
        $part2->save();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part3 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part3->parent()->associate($business1);
        $part3->child()->associate($person1);
        $part3->save();

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'with-financial-objects-without-related-kinds', fn () => [])
    ->afterCreatingState(Application::class, 'with-financial-objects-without-related-kinds', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('consumer-individual')->make([
                'kind_id' => null,
            ]));

        /** @var \App\Models\Application\Person $person */
        $person = $application->people()->save(
            factory(Person::class)->state('primary-person')->make()
        );

        $part = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $part->parent()->associate($loan);
        $part->child()->associate($person);
        $part->save();

        /** @var \App\Models\Application\Income $income */
        $income = $application->incomes()->save(
            factory(Income::class)->make([
                'kind_id' => null,
                'income_situation' => IncomeSituation::secondary()->value,
                'net_monthly_amount' => 654,
            ])
        );

        $income->people()->attach($person);
        $income->save();

        /** @var \App\Models\Application\Asset $asset */
        $asset = $application->assets()->save(
            factory(Asset::class)->make([
                'kind_id' => null,
                'asset_value' => 4321,
            ])
        );

        $asset->people()->attach($person);
        $asset->save();

        /** @var \App\Models\Application\Liability $liability1 */
        $liability = $application->liabilities()->save(
            factory(Liability::class)->make([
                'kind_id' => null,
                'amount_owing' => 65432,
                'to_be_paid_out' => 'No',
            ])
        );

        $liability->people()->attach($person);
        $liability->save();

        /** @var \App\Models\Application\Expense $expense1 */
        $expense1 = $application->expenses()->save(
            factory(Expense::class)->make([
                'kind_id' => null,
                'payment_frequency' => Frequency::monthly()->value,
                'payment_amount' => 1000,
                'living_food_and_clothing' => 100,
                'living_transport' => 100,
                'living_utilities_and_rates' => 100,
                'living_lifestyle' => 100,
                'living_tv_and_communications' => 100,
                'living_child_care_fees' => 100,
                'living_family_maintenance' => 100,
                'living_insurance' => 100,
                'living_education' => 100,
                'living_other_living_expenses' => 100,
            ])
        );

        $expense1->people()->attach($person);
        $expense1->save();

        /** @var \App\Models\Application\Expense $expense2 */
        $expense2 = $application->expenses()->save(
            factory(Expense::class)->make([
                'kind_id' => '11-11',
                'payment_frequency' => Frequency::fortnightly()->value,
                'payment_amount' => 2000,
            ])
        );

        $expense2->people()->attach($person);
        $expense2->liabilities()->attach($liability);
        $expense2->save();

        $application->purchases()->save(
            factory(Purchase::class)->state('motor-vehicle')->make()
        );

        $application->box()->save(
            factory(Box::class)->make()
        );

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'commercial-payg-chattel-mortgage', fn () => [])
    ->afterCreatingState(Application::class, 'commercial-payg-chattel-mortgage', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('commercial-entity')->make()
        );

        /** @var \App\Models\Application\Person $person */
        $person = $application->people()->save(
            factory(Person::class)->state('consumer-individual')->make()
        );

        $part = $application->parts()->save(
            factory(Part::class)->state('consumer-individual')->make()
        );

        $part->parent()->associate($loan);
        $part->child()->associate($person);
        $part->save();

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'commercial-trust-individual-trustee', fn () => [])
    ->afterCreatingState(Application::class, 'commercial-trust-individual-trustee', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('commercial-trust')->make()
        );

        /** @var \App\Models\Application\Business $business1 */
        $business1 = $application->businesses()->save(
            factory(Business::class)->state('commercial-company')->make()
        );

        $part1 = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $part1->parent()->associate($loan);
        $part1->child()->associate($business1);
        $part1->save();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part2 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part2->parent()->associate($business1);
        $part2->child()->associate($person1);
        $part2->save();

        /** @var \App\Models\Application\Person $person2 */
        $person2 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part3 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part3->parent()->associate($business1);
        $part3->child()->associate($person2);
        $part3->save();

        /** @var \App\Models\Application\Person $person3 */
        $person3 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part4 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part4->parent()->associate($business1);
        $part4->child()->associate($person3);
        $part4->save();

        /** @var \App\Models\Application\Income $income */
        $income = $application->incomes()->save(
            factory(Income::class)->state('current-payg-employment')->make()
        );

        $income->businesses()->attach($business1);
        $income->save();

        $application->purchases()->save(
            factory(Purchase::class)->make()
        );

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'commercial-sole-trader', fn () => [])
    ->afterCreatingState(Application::class, 'commercial-sole-trader', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('commercial-sole-trader')->make()
        );

        /** @var \App\Models\Application\Person $person */
        $person = $application->people()->save(
            factory(Person::class)->state('consumer-individual')->make()
        );

        $part = $application->parts()->save(
            factory(Part::class)->state('consumer-individual')->make()
        );

        $part->parent()->associate($loan);
        $part->child()->associate($person);
        $part->save();

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'commercial-trust-company-trustee', fn () => [])
    ->afterCreatingState(Application::class, 'commercial-trust-company-trustee', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('commercial-trust')->make()
        );

        /** @var \App\Models\Application\Business $business1 */
        $business1 = $application->businesses()->save(
            factory(Business::class)->state('commercial-company')->make()
        );

        $part1 = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $part1->parent()->associate($loan);
        $part1->child()->associate($business1);
        $part1->save();

        /** @var \App\Models\Application\Person $person1 */
        $person1 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part2 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part2->parent()->associate($business1);
        $part2->child()->associate($person1);
        $part2->save();

        /** @var \App\Models\Application\Person $person2 */
        $person2 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part3 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part3->parent()->associate($business1);
        $part3->child()->associate($person2);
        $part3->save();

        /** @var \App\Models\Application\Person $person3 */
        $person3 = $application->people()->save(
            factory(Person::class)->make()
        );

        $part4 = $application->parts()->save(
            factory(Part::class)->state('director')->make()
        );

        $part4->parent()->associate($business1);
        $part4->child()->associate($person3);
        $part4->save();

        /** @var \App\Models\Application\Income $income */
        $income = $application->incomes()->save(
            factory(Income::class)->state('current-payg-employment')->make()
        );

        $income->businesses()->attach($business1);
        $income->save();

        $application->purchases()->save(
            factory(Purchase::class)->make()
        );

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });

$factory
    ->state(Application::class, 'consumer-non-borrowing-spouse', fn () => [])
    ->afterCreatingState(Application::class, 'consumer-non-borrowing-spouse', function (Application $application, Faker $faker) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = $application->loan()->save(
            factory(Loan::class)->state('consumer-joint')->make()
        );

        /** @var \App\Models\Application\Person $primaryPerson */
        $primaryPerson = $application->people()->save(
            factory(Person::class)->state('primary-person')->make()
        );

        /** @var \App\Models\Application\Part $partPriorityOne */
        $partPriorityOne = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );

        $partPriorityOne->parent()->associate($loan);
        $partPriorityOne->child()->associate($primaryPerson);
        $partPriorityOne->save();

        /** @var \App\Models\Application\Person $secondaryPerson */
        $secondaryPerson = $application->people()->save(
            factory(Person::class)->state('secondary-person')->make()
        );

        /** @var \App\Models\Application\Part $partPriorityTwo */
        $partPriorityTwo = $application->parts()->save(
            factory(Part::class)->state('non-borrowing-spouse')->make()
        );

        $partPriorityTwo->parent()->associate($loan);
        $partPriorityTwo->child()->associate($secondaryPerson);
        $partPriorityTwo->save();

        /** @var \App\Models\Application\Income $income1 */
        $income1 = $application->incomes()->save(
            factory(Income::class)->state('current-payg-employment')->make()
        );

        $income1->people()->attach($primaryPerson);
        $income1->save();

        /** @var \App\Models\Application\Income $income2 */
        $income2 = $application->incomes()->save(
            factory(Income::class)->state('secondary-superannuation')->make()
        );

        $income2->people()->attach($primaryPerson);
        $income2->save();

        /** @var \App\Models\Application\Income $income3 */
        $income3 = $application->incomes()->save(
            factory(Income::class)->state('current-self-employed')->make()
        );

        $income3->people()->attach($secondaryPerson);
        $income3->save();

        /** @var \App\Models\Application\Income $income4 */
        $income4 = $application->incomes()->save(
            factory(Income::class)->state('secondary-age-pension')->make()
        );

        $income4->people()->attach($secondaryPerson);
        $income4->save();

        /** @var \App\Models\Application\Income $income5 */
        $income5 = $application->incomes()->save(
            factory(Income::class)->state('secondary-workers-compensations')->make()
        );

        $income5->people()->attach($secondaryPerson);
        $income5->save();

        /** @var \App\Models\Application\Asset $asset1 */
        $asset1 = $application->assets()->save(
            factory(Asset::class)->state('investment-property')->make()
        );

        $asset1->people()->attach($primaryPerson);
        $asset1->save();

        /** @var \App\Models\Application\Asset $asset2 */
        $asset2 = $application->assets()->save(
            factory(Asset::class)->state('personal-account')->make()
        );

        $asset2->people()->attach($primaryPerson);
        $asset2->save();

        /** @var \App\Models\Application\Asset $asset3 */
        $asset3 = $application->assets()->save(
            factory(Asset::class)->state('owner-occupied')->make()
        );

        $asset3->people()->attach($primaryPerson);
        $asset3->save();

        /** @var \App\Models\Application\Liability $liability1 */
        $liability1 = $application->liabilities()->save(
            factory(Liability::class)->state('mortgage-investment')->make()
        );

        $liability1->people()->attach($primaryPerson);
        $liability1->people()->attach($secondaryPerson);
        $liability1->save();

        /** @var \App\Models\Application\Liability $liability2 */
        $liability2 = $application->liabilities()->save(
            factory(Liability::class)->state('credit-card')->make()
        );

        $liability2->people()->attach($primaryPerson);
        $liability2->save();

        /** @var \App\Models\Application\Expense $expense1 */
        $expense1 = $application->expenses()->save(
            factory(Expense::class)->state('mortgage-investment')->make()
        );

        $expense1->people()->attach($primaryPerson);
        $expense1->people()->attach($secondaryPerson);
        $expense1->liabilities()->attach($liability1);
        $expense1->save();

        /** @var \App\Models\Application\Expense $expense2 */
        $expense2 = $application->expenses()->save(
            factory(Expense::class)->state('credit-card')->make()
        );

        $expense2->people()->attach($primaryPerson);
        $expense2->liabilities()->attach($liability2);
        $expense2->save();

        /** @var \App\Models\Application\Expense $expense3 */
        $expense3 = $application->expenses()->save(
            factory(Expense::class)->state('living-expenses')->make()
        );

        $expense3->people()->attach($primaryPerson);
        $expense3->people()->attach($secondaryPerson);
        $expense3->save();

        /** @var \App\Models\Application\Expense $expense4 */
        $expense4 = $application->expenses()->save(
            factory(Expense::class)->state('fuel-card')->make()
        );

        $expense4->people()->attach($primaryPerson);
        $expense4->save();

        $application->purchases()->save(
            factory(Purchase::class)->state('motor-vehicle')->make()
        );

        $application->box()->save(
            factory(Box::class)->make()
        );

        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    });
