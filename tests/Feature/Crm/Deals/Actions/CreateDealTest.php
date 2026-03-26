<?php

declare(strict_types=1);

use App\Crm\Deals\Actions\CreateDeal;
use App\Crm\Notifications\ApplicationAssigned;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Enums\Leads\Purpose;
use App\Enums\Leads\Source;
use App\Models\Application\Calculator;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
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

it('creates organisation and individual for AFX referral when none exist', function () {
    $introducerGroup = Group::factory()->afx()->create();
    $referralHub = ReferralHub::factory()->for($this->brokerGroup)->create();

    $introducerUser = User::factory()
        ->active()
        ->create();
    $introducerUser->groups()->attach($introducerGroup);
    $introducerUser->defaultGroup()->associate($introducerGroup);
    $introducerUser->save();

    $applicant = Individual::factory()
        ->ownedBy($this->user)
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    expect(Organisation::query()->where('introducer_group_id', $introducerGroup->id)->exists())->toBeFalse();

    $application = $this->action->__invoke(
        assignTo: $this->user,
        applicationType: ApplicationFormType::Individual,
        productType: ProductType::ConsumerLoan,
        applicant: $applicant,
        leadSource: Source::ReferralAssetFinanceExchange,
        introducerGroup: $introducerGroup,
        introducerUser: $introducerUser,
    );

    // Organisation and Individual should have been auto-created.
    $organisation = $introducerGroup->refresh()->introducerOrganisationForBrokerGroup($this->brokerGroup);
    $individual = $introducerUser->refresh()->introducerIndividualForBrokerGroup($this->brokerGroup);

    expect($organisation)->not->toBeNull();
    expect($individual)->not->toBeNull();

    $lead = $application->leads()->first();
    expect($lead)
        ->source->toBe(Source::ReferralAssetFinanceExchange)
        ->introducer_business_name->toBe($organisation->display_name)
        ->introducer_business_abn->toBe($organisation->abn)
        ->introducer_first_name->toBe($individual->first_name)
        ->introducer_last_name->toBe($individual->last_name);
});

it('does not create duplicate entities for AFX referral when they already exist', function () {
    $introducerGroup = Group::factory()->afx()->create();
    $referralHub = ReferralHub::factory()->for($this->brokerGroup)->create();

    $introducerUser = User::factory()
        ->active()
        ->create();
    $introducerUser->groups()->attach($introducerGroup);
    $introducerUser->defaultGroup()->associate($introducerGroup);
    $introducerUser->save();

    // Pre-create the Organisation and Individual.
    $existingOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    $existingIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
    $existingIndividual->introducerUsers()->attach($introducerUser);

    $applicant = Individual::factory()
        ->ownedBy($this->user)
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $organisationCountBefore = Organisation::query()->where('owning_broker_group_id', $this->brokerGroup->id)->count();
    $individualCountBefore = Individual::query()->where('owning_broker_group_id', $this->brokerGroup->id)->count();

    $application = $this->action->__invoke(
        assignTo: $this->user,
        applicationType: ApplicationFormType::Individual,
        productType: ProductType::ConsumerLoan,
        applicant: $applicant,
        leadSource: Source::ReferralAssetFinanceExchange,
        introducerGroup: $introducerGroup,
        introducerUser: $introducerUser,
    );

    // No new entities should have been created.
    expect(Organisation::query()->where('owning_broker_group_id', $this->brokerGroup->id)->count())->toBe($organisationCountBefore);
    expect(Individual::query()->where('owning_broker_group_id', $this->brokerGroup->id)->count())->toBe($individualCountBefore);

    $lead = $application->leads()->first();
    expect($lead)
        ->source->toBe(Source::ReferralAssetFinanceExchange)
        ->introducer_business_name->toBe($existingOrganisation->display_name)
        ->introducer_business_abn->toBe($existingOrganisation->abn)
        ->introducer_first_name->toBe($existingIndividual->first_name)
        ->introducer_last_name->toBe($existingIndividual->last_name);
});

it('denormalises introducer data on lead for AFX referral', function () {
    $introducerGroup = Group::factory()->afx()->create(['abn' => '12345678901']);
    $referralHub = ReferralHub::factory()->for($this->brokerGroup)->create();

    $introducerUser = User::factory()
        ->active()
        ->create();
    $introducerUser->groups()->attach($introducerGroup);
    $introducerUser->defaultGroup()->associate($introducerGroup);
    $introducerUser->save();

    $applicant = Individual::factory()
        ->ownedBy($this->user)
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $application = $this->action->__invoke(
        assignTo: $this->user,
        applicationType: ApplicationFormType::Individual,
        productType: ProductType::ConsumerLoan,
        applicant: $applicant,
        leadSource: Source::ReferralAssetFinanceExchange,
        introducerGroup: $introducerGroup,
        introducerUser: $introducerUser,
    );

    $lead = $application->leads()->first();

    expect($lead)
        ->source->toBe(Source::ReferralAssetFinanceExchange)
        ->introducer_business_name->not->toBeNull()
        ->introducer_business_abn->not->toBeNull()
        ->introducer_first_name->not->toBeNull()
        ->introducer_last_name->not->toBeNull()
        ->introducer_email->toBe($introducerUser->email);
});
