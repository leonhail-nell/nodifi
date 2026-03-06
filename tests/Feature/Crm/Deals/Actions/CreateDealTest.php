<?php

declare(strict_types=1);

use App\Crm\Deals\Actions\CreateDeal;
use App\Crm\Notifications\ApplicationAssigned;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Enums\Leads\Purpose;
use App\Models\Application\Calculator;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->user = User::factory()
        ->active()
        ->create();

    $this->user->groups()->attach($this->brokerGroup);
    $this->user->defaultGroup()->associate($this->brokerGroup);
    $this->user->save();

    $this->action = app(CreateDeal::class);

    actingAs($this->user);
});

it('notifies the owner if not being assigned to the creating broker', function () {
    Notification::fake();

    $otherUser = User::factory()
        ->for($this->brokerGroup, 'defaultGroup')
        ->hasAttached($this->brokerGroup)
        ->groupAppManager()
        ->create();

    $applicant = Individual::factory()
        ->ownedBy($this->user)
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $this->action->__invoke(
        assignTo: $otherUser,
        applicationType: ApplicationFormType::Individual,
        productType: ProductType::ConsumerLoan,
        applicant: $applicant,
        leadSource: null,
        leadAmount: null,
        leadPurpose: null,
        introducerGroup: null,
        introducerUser: null,
        introducerSupportUser: null,
        leadNotes: null,
    );

    Notification::assertSentTo($otherUser, ApplicationAssigned::class);
});

it('creates scorecards for businesses', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $user = User::factory()
        ->create();

    $user
        ->defaultGroup()
        ->associate($group)
        ->save();

    $wineBrothers = Organisation::factory()
        ->wineBrothers()
        ->ownedByBrokerGroup($group)
        ->create();

    app(CreateDeal::class)->__invoke(
        assignTo: $user,
        applicationType: ApplicationFormType::Business,
        productType: ProductType::ChattelMortgageSSA,
        applicant: $wineBrothers,
    );

    // Four scorecards, and an aggregate for the consolidated group.
    expect(Calculator::all())
        ->toHaveCount(5)
        ->reject->isFinancialScorecard()->toHaveCount(0);
});

it('creates scorecards for sole trader applicants', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $user = User::factory()
        ->create();

    $user
        ->defaultGroup()
        ->associate($group)
        ->save();

    $wineBrothers = Organisation::factory()
        ->wineBrothers()
        ->ownedByBrokerGroup($group)
        ->create();

    app(CreateDeal::class)->__invoke(
        assignTo: $user,
        applicationType: ApplicationFormType::Commercial,
        productType: ProductType::ChattelMortgageSSA,
        applicant: Individual::firstWhere('first_name', 'Judy'),
    );

    expect(Calculator::all())
        // One scorecard, and an aggregate for the consolidated group.
        ->toHaveCount(2)
        ->reject->isFinancialScorecard()->toHaveCount(0);
});

it('sets loan type to unsecured when purpose is unsecured', function () {
    $applicant = Individual::factory()
        ->ownedBy($this->user)
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $application = $this->action->__invoke(
        assignTo: $this->user,
        applicationType: ApplicationFormType::Individual,
        productType: ProductType::ConsumerLoan,
        applicant: $applicant,
        leadPurpose: Purpose::Unsecured,
    );

    expect($application->leads()->first())
        ->loan_type->toBe(LoanType::unsecured()->value);
});

it('sets loan type to asset finance when purpose is not unsecured', function () {
    $applicant = Individual::factory()
        ->ownedBy($this->user)
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $application = $this->action->__invoke(
        assignTo: $this->user,
        applicationType: ApplicationFormType::Individual,
        productType: ProductType::ConsumerLoan,
        applicant: $applicant,
        leadPurpose: Purpose::MotorVehicle,
    );

    expect($application->leads()->first())
        ->loan_type->toBe(LoanType::assetFinance()->value);
});
