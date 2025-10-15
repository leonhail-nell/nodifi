<?php

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\ClientApi\Scope;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\NodifiCRM\Jobs\PushAttributionToNodifiCRM;
use App\NodifiCRM\Jobs\SyncNoteToNodifiCrm;
use App\User;
use Illuminate\Support\Facades\Queue;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksSnowflakes::class,
);

beforeEach(function () {
    test()->travelTo('2024-06-26 12:50:00');

    config(['bits.epoch' => test()->now()]);

    $this->withoutDefer();

    $this->withWorker(1)->withSequence(1)->mockSnowflakes();
});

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
    )->assertUnprocessable();

    assertDatabaseEmpty(Lead::class);
});

it('can create a lead', function () {
    $user = User::factory()->hasAttached(Group::factory()->canOwnApplications()->nodifiCrm())->create([
        'id' => '135168',
    ]);

    $notes = <<<'NOTES'
Credit Rating: Poor
Over 18 Years: Yes
Australian Resident: No
Employment Status: Full Time
Submission Date: 2024-03-18 16:11:00
Submission Ip: 127.0.0.1
NOTES;

    Queue::fake([
        CreateFoldersForApplication::class,
        SyncNoteToNodifiCrm::class,
        PushAttributionToNodifiCRM::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => MockResponse::make([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAF',
                ],
            ],
        ]),
        CreateRecord::class => MockResponse::make([
            'id' => 'abc123DEf',
            'success' => true,
            'errors' => [],
        ]),
    ]);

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
            'broker_id' => $user->id,
            'broker_group_id' => $user->groups->first()->id,
        ],
        headers: $this->authenticateAsGuest(null, Scope::SubmitLeads)
    )->assertCreated();

    assertDatabaseHas(Lead::class, [
        'nodifi_crm_reference' => 'abc123DEf',
        'application_type' => ApplicationType::consumerIndividual()->value,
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
        'notes' => $notes,
    ]);

    assertDatabaseHas(Application::class, [
        'owner_user_id' => $user->id,
        'group_id' => $user->groups->first()->id,
        'status' => ApplicationStatus::draft()->value,
        'stage' => ApplicationStage::active()->value,
    ]);

    Queue::assertPushed(SyncNoteToNodifiCrm::class);
});

it('can create a lead with owner user not found in SF', function (array $query, ?string $ownerId) {
    $user = User::factory()->hasAttached(Group::factory()->canOwnApplications()->nodifiCrm())->create([
        'id' => '885043203943370752',
    ]);

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) use ($query) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $requestQuery = $request->defaultQuery()['q'] ?? null;

            return match (true) {
                str_contains($requestQuery, "NodifiUserId__c = '885043203943370752'") => MockResponse::make($query),
                default => MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []]),
            };
        },
        CreateRecord::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord */
            $request = $request->getRequest();

            return match ($request->resolveEndpoint()) {
                'sobjects/Lead' => MockResponse::make([
                    'id' => 'abc123DEf',
                    'success' => true,
                    'errors' => [],
                ]),
                default => MockResponse::make([
                    'id' => 'default-id',
                    'success' => true,
                    'errors' => [],
                ]),
            };
        },
    ]);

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
            'broker_id' => $user->id,
            'broker_group_id' => $user->groups->first()->id,
        ],
        headers: $this->authenticateAsGuest(null, Scope::SubmitLeads)
    )->assertCreated();

    assertDatabaseHas(Lead::class, [
        'application_type' => ApplicationType::consumerIndividual()->value,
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
        'stage' => ApplicationStage::active()->value,
    ]);
})->with([
    'No users found' => [
        [
            'totalSize' => 0,
            'done' => true,
            'records' => [],
        ],
        null,
    ],
    'No query response' => [
        [],
        null,
    ],
    'Too many query results' => [
        [
            'totalSize' => 2,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAF',
                ],
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZtestF',
                    ],
                    'Id' => '0059200000B4ZtestF',
                ],
            ],
        ],
        '0059200000B4ZbxAAF',
    ],
]);
