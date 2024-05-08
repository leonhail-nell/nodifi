<?php

use App\Enums\ClientApi\Scope;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksForrest::class,
);

it('forbids unauthorised lead creation', function () {
    postJson(
        uri: route('api.v2.client.embr.leads.create'),
        data: [
            'first_name' => 'Ace',
            'last_name' => 'Ventura',
            'email' => 'aceventura@petdetective.test',
        ],
        headers: $this->authenticateAsGuest()
    )->assertForbidden();

    assertDatabaseEmpty(Lead::class);
});

it('disallows lead creation without relevant scope', function () {
    postJson(
        uri: route('api.v2.client.embr.leads.create'),
        data: [
            'first_name' => 'Ace',
            'last_name' => 'Ventura',
            'email' => 'aceventura@petdetective.test',
        ],
        headers: $this->authenticateAsGuest(scope: Scope::ReadTeamMembers)
    )->assertForbidden();

    assertDatabaseEmpty(Lead::class);
});

it('wont create lead without all required information', function () {
    postJson(
        uri: route('api.v2.client.embr.leads.create'),
        data: [
            'first_name' => 'Ace',
            'last_name' => 'Ventura',
            'email' => 'aceventura@petdetective.test',
        ],
        headers: $this->authenticateAsGuest(null, Scope::SubmitLeads)
    )->assertBadRequest();

    assertDatabaseEmpty(Lead::class);
});

it('can create a lead', function () {
    test()->mockForrest(fn ($mock) => $mock->shouldReceive('sobjects')->once());

    postJson(
        uri: route('api.v2.client.embr.leads.create'),
        data: [
            'first_name' => 'Ace',
            'last_name' => 'Ventura',
            'mobile' => '0400 000 000',
            'email' => 'aceventura@petdetective.test',
            'city' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
            'employment_status' => 'Full Time',
            'over_18_years' => true,
            'australian_resident' => false,
            'borrow_amount' => 50_000,
            'credit_rating' => 'Poor',
            'vehicle_make' => 'Chevrolet',
            'vehicle_model' => 'Monte Carlo',
            'submission_date' => '2024-03-18 16:11:00',
            'submission_ip' => '127.0.0.1',
            'broker_id' => ($user = User::factory()->hasAttached(Group::factory()->canOwnApplications()->nodifiCrm())->create())->id,
            'broker_group_id' => $user->groups->first()->id,
        ],
        headers: $this->authenticateAsGuest(null, Scope::SubmitLeads)
    )->assertCreated();

    assertDatabaseHas(Lead::class, [
        'loan_type' => LoanType::assetFinance()->value,
        'form' => Form::embr()->value,
        'person_1_first_name' => 'Ace',
        'person_1_last_name' => 'Ventura',
        'person_1_mobile' => '0400000000',
        'person_1_email' => 'aceventura@petdetective.test',
        'person_1_address_1_suburb' => 'Netley',
        'person_1_address_1_state' => 'South Australia',
        'person_1_address_1_postcode' => '5037',
        'purchase_1_make' => 'Chevrolet',
        'purchase_1_model' => 'Monte Carlo',
        'purchase_1_variant' => null,
        'purchase_1_purchase_price' => '50000.00',
        'notes' => <<<'NOTES'
Credit Rating: Poor
Over 18 Years: Yes
Australian Resident: No
Employment Status: Full Time
Submission Date: 2024-03-18 16:11:00
Submission Ip: 127.0.0.1
NOTES,
    ]);

    assertDatabaseHas(Application::class, [
        'owner_user_id' => $user->id,
        'group_id' => $user->groups->first()->id,
        'status' => ApplicationStatus::draft()->value,
        'stage' => ApplicationStage::new()->value,
    ]);
});
