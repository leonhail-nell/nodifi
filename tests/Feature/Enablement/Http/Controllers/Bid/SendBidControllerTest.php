<?php

declare(strict_types=1);

use App\Documents\Jobs\SendBidDocumentToSign;
use App\Enablement\Http\Controllers\Bid\SendBidController;
use App\Enums\LenderSlug;
use App\Enums\Settlement;
use App\Enums\YesNo;
use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Expense;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Application\Liability;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\MyCRM\Requests\Brokers\GetBrokerTopLendersRequest;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\User;
use Laravel\Passport\Passport;
use Mockery\MockInterface;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
);

describe(SendBidController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('dispatches send bid document event and returns uri', function () {
        Queue::fake();

        $this->instance(
            SalesforceDataController::class,
            Mockery::mock(SalesforceDataController::class, function (MockInterface $mock) {
                $mock->shouldReceive('getBrokerId')->andReturn('123');
                $mock->shouldReceive('fetchBrokerContactById')->andReturn([0 => (object) ['Id' => '123']]);
                $mock->shouldReceive('fetchReferralCompanyContactById')->andReturn([
                    (object) [
                        'Id' => '123',
                        'Contact_Email1__c' => '123.company@nodifi.test',
                        'Partner_Name__c' => 'Test Company',
                        'Contact_First_Name__c' => 'Test',
                        'Contact_Last_Name__c' => 'Company-Contact',
                        'Contact_Mobile1__c' => '0400000000',
                        'Nodifi_Tenancy__c' => 'Nodifi Test',
                        'Nodifi_User_Role__c' => 'Tester',
                        'Partner__c' => 'Nodifi Partner',
                        'Associated_Account__c' => 'Nodifi Associate',
                        'Active__c' => 1,
                        'Partner_Contact_Reference_Number1__c' => 'TEST123',
                        'Credit_Rep_or_Employee__c' => null,
                        'ACR_Number__c' => '45678',
                        'Relationship_Type__c' => null,
                    ],
                ]);
                $mock->shouldReceive('fetchPartnerById')->andReturn([
                    (object) [
                        'Id' => '123',
                        'Name' => 'Test Partner',
                        'Legal_Entity_Name__c' => 'Test Partner Pty Ltd',
                        'Full_Address__c' => '1/262 Marion Road, Netley SA 5037',
                        'Credit_Authority_Type__c' => 'Yes',
                        'Credit_Authority_Number__c' => 'CAN123',
                        'Partner_ABN1__c' => '12345678901',
                        'Licensee__c' => 'Yes',
                        'Licensee_Name__c' => 'Test Partner',
                        'Licensee_Full_Address__c' => '1/262 Marion Road, Netley SA 5037',
                        'Licensee_ACL__c' => 'Test License Number',
                        'Licensee_ABN__c' => null,
                        'Licensee_Email__c' => null,
                        'BrandingColour_Primary__c' => null,
                        'LogoURL__c' => null,
                    ],
                ]);
                $mock->shouldReceive('fetchLegalEntityName')->andReturn([0 => (object) ['Name' => 'Bobs Finance']]);
                $mock->shouldReceive('fetchAccountById')->andReturn([
                    (object) [
                        'Name' => 'Testy Test',
                        'FirstName' => 'Testy',
                        'LastName' => 'Test',
                    ],
                ]);
            })
        );

        $this->resolveActor('user')->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

        $actor = $this->resolveActor('user');

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
        ]), fn (Group $group) => $group->users()->attach($actor));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create([
                'group_id' => $group->id,
            ]);

        $application->loan()->update([
            'actual_term_months' => 27,
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
            'actual_monthly_payments' => 1234,
        ]);

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
                'client_additional_payments' => YesNo::Yes->value,
                'client_settlement' => Settlement::Days7->value,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
                'monthly_payment' => 1234,
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]),
            [
                'cost' => 'A random cost',
                'customerStatedPriorities' => 'Some priorities',
                'customerStatedNeedsAndObjectives' => 'Some objectives',
                'customerPersonalCircumstances' => 'A personal circumstance',
                'otherRationaleOrComments' => 'Some other comments',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'Other',
                'payingReferralFees' => false,
                'referralPartnerName' => null,
                'referralFeeMethod' => null,
                'referralFeeEstimate' => null,
                'secondaryLenderReason' => 'secondary lender reason',
                'hasChangingCircumstances' => true,
                'changingCircumstancesDetails' => 'Changing job.',
            ]
        )
            ->assertCreated()
            ->assertJsonPath('uri', fn ($uri) => ! empty($uri));

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
            'recommendation_cost' => 'A random cost',
            'recommendation_priorities' => 'Some priorities',
            'recommendation_needs_objectives' => 'Some objectives',
            'recommendation_circumstances' => 'A personal circumstance',
            'recommendation_other' => 'Some other comments',
            'tmd_client_fit' => 'No',
            'tmd_client_recommendation_reason_other' => 'Other',
            'referral_fee_payment' => 0,
            'referral_partner_name' => null,
            'referral_fee_estimate' => null,
            'referral_fee_method' => null,
            'alternative_summary' => 'secondary lender reason',
            'has_changing_circumstances' => true,
            'changing_circumstances_details' => 'Changing job.',
        ]);

        Queue::assertPushed(SendBidDocumentToSign::class);
    });

    it('updates the bid document data when sending', function () {
        Queue::fake();

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $this->resolveActor('user')->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

        /** @var \App\User $user */
        Passport::actingAs($user = User::factory()->active()->create([
            'first_name' => 'Junior',
            'last_name' => 'Johns',
            'username' => 'testing.bidbroker.065099',
            'mycrm_id' => '123456',
        ]));

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
        ]), fn (Group $group) => $group->users()->attach($user));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($user)
            ->create([
                'group_id' => $group->id,
            ]);

        $application->loan()->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
            'actual_monthly_payments' => 1234,
        ]);

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => true,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
                'client_additional_payments' => YesNo::Yes->value,
                'client_settlement' => Settlement::Days7->value,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
                'monthly_payment' => 1234,
            ])
        );

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]),
            [
                'cost' => 'A random cost',
                'customerStatedPriorities' => 'Some priorities',
                'customerStatedNeedsAndObjectives' => 'Some objectives',
                'customerPersonalCircumstances' => 'A personal circumstance',
                'otherRationaleOrComments' => 'Some other comments',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'Other',
                'payingReferralFees' => false,
                'referralPartnerName' => null,
                'referralFeeMethod' => null,
                'referralFeeEstimate' => null,
                'secondaryLenderReason' => 'secondary lender reason',
                'hasChangingCircumstances' => true,
                'changingCircumstancesDetails' => 'Changing job.',
            ]
        )
            ->assertCreated()
            ->assertJsonPath('uri', fn ($uri) => ! empty($uri));

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
            'recommendation_cost' => 'A random cost',
            'recommendation_priorities' => 'Some priorities',
            'recommendation_needs_objectives' => 'Some objectives',
            'recommendation_circumstances' => 'A personal circumstance',
            'recommendation_other' => 'Some other comments',
            'tmd_client_fit' => 'No',
            'tmd_client_recommendation_reason_other' => 'Other',
            'referral_fee_payment' => 0,
            'referral_partner_name' => null,
            'referral_fee_estimate' => null,
            'referral_fee_method' => null,
            'alternative_summary' => 'secondary lender reason',
            'has_changing_circumstances' => true,
            'changing_circumstances_details' => 'Changing job.',
        ]);

        Queue::assertPushed(SendBidDocumentToSign::class);
    });

    it('returns bad request if no bid exists on application', function () {
        Queue::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable();
    });

    it('returns bad request if no alternative bid lender exists on application', function () {
        Queue::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable();
    });

    it('returns errors when data missing via salesforce', function () {
        Queue::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'broker.brokerGroup.creditAuthDetails',
                'broker.brokerGroup.legalEntityName',
                'preferencesAndPriorities.preferences.preferredSettlement',
                'preferencesAndPriorities.preferences.additionalPayments',
                'primaryLender.lender.name',
            );

        Queue::assertNotPushed(SendBidDocumentToSign::class);
    });

    it('returns errors when data missing via mycrm', function () {
        Queue::fake();

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $user = User::factory()->active()->create([
            'first_name' => 'Junior',
            'last_name' => 'Johns',
            'username' => 'testing.bidbroker.065099',
            'mycrm_id' => '123456',
        ]);

        /** @var \App\User $user */
        Passport::actingAs($user);

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($user)
            ->create();

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => true,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
            ])
        );

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'broker.brokerGroup.fullAddress',
                'broker.brokerGroup.abn',
                'preferencesAndPriorities.preferences.preferredSettlement',
                'preferencesAndPriorities.preferences.additionalPayments',
                'primaryLender.lender.name',
            );

        Queue::assertNotPushed(SendBidDocumentToSign::class);
    });

    it('returns errors when monthly payment is not set or equal to 0 for both primary and secondary lender', function () {
        Queue::fake();

        $this->instance(
            SalesforceDataController::class,
            Mockery::mock(SalesforceDataController::class, function (MockInterface $mock) {
                $mock->shouldReceive('getBrokerId')->andReturn('123');
                $mock->shouldReceive('fetchBrokerContactById')->andReturn([0 => (object) ['Id' => '123']]);
                $mock->shouldReceive('fetchReferralCompanyContactById')->andReturn([
                    (object) [
                        'Id' => '123',
                        'Contact_Email1__c' => '123.company@nodifi.test',
                        'Partner_Name__c' => 'Test Company',
                        'Contact_First_Name__c' => 'Test',
                        'Contact_Last_Name__c' => 'Company-Contact',
                        'Contact_Mobile1__c' => '0400000000',
                        'Nodifi_Tenancy__c' => 'Nodifi Test',
                        'Nodifi_User_Role__c' => 'Tester',
                        'Partner__c' => 'Nodifi Partner',
                        'Associated_Account__c' => 'Nodifi Associate',
                        'Active__c' => 1,
                        'Partner_Contact_Reference_Number1__c' => 'TEST123',
                        'Credit_Rep_or_Employee__c' => null,
                        'ACR_Number__c' => '45678',
                        'Relationship_Type__c' => null,
                    ],
                ]);
                $mock->shouldReceive('fetchPartnerById')->andReturn([
                    (object) [
                        'Id' => '123',
                        'Name' => 'Test Partner',
                        'Legal_Entity_Name__c' => 'Test Partner Pty Ltd',
                        'Full_Address__c' => '1/262 Marion Road, Netley SA 5037',
                        'Credit_Authority_Type__c' => 'Yes',
                        'Credit_Authority_Number__c' => 'CAN123',
                        'Partner_ABN1__c' => '12345678901',
                        'Licensee__c' => 'Yes',
                        'Licensee_Name__c' => 'Test Partner',
                        'Licensee_Full_Address__c' => '1/262 Marion Road, Netley SA 5037',
                        'Licensee_ACL__c' => 'Test License Number',
                        'Licensee_ABN__c' => null,
                        'Licensee_Email__c' => null,
                        'BrandingColour_Primary__c' => null,
                        'LogoURL__c' => null,
                    ],
                ]);
                $mock->shouldReceive('fetchLegalEntityName')->andReturn([0 => (object) ['Name' => 'Bobs Finance']]);
                $mock->shouldReceive('fetchAccountById')->andReturn([
                    (object) [
                        'Name' => 'Testy Test',
                        'FirstName' => 'Testy',
                        'LastName' => 'Test',
                    ],
                ]);
            })
        );

        $this->resolveActor('user')->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

        $actor = $this->resolveActor('user');

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
        ]), fn (Group $group) => $group->users()->attach($actor));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create([
                'group_id' => $group->id,
            ]);

        $application->loan()->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
            'actual_monthly_payments' => null,
        ]);

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
                'client_additional_payments' => YesNo::Yes->value,
                'client_settlement' => Settlement::Days7->value,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
                'monthly_payment' => 0,
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]),
            [
                'cost' => 'A random cost',
                'customerStatedPriorities' => 'Some priorities',
                'customerStatedNeedsAndObjectives' => 'Some objectives',
                'customerPersonalCircumstances' => 'A personal circumstance',
                'otherRationaleOrComments' => 'Some other comments',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'Other',
                'payingReferralFees' => false,
                'referralPartnerName' => null,
                'referralFeeMethod' => null,
                'referralFeeEstimate' => null,
                'secondaryLenderReason' => 'secondary lender reason',
                'hasChangingCircumstances' => true,
                'changingCircumstancesDetails' => 'Changing job.',
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'primaryLender.monthlyRepayment',
                'secondaryLender.monthlyRepayment',
            );

        Queue::assertNotPushed(SendBidDocumentToSign::class);
    });

    it('requires preferred balloon when not personal loan', function () {
        Queue::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        $application->loan->update([
            'requested_balloon' => null,
        ]);

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'broker.brokerGroup.creditAuthDetails',
                'broker.brokerGroup.legalEntityName',
                'preferencesAndPriorities.preferences.preferredSettlement',
                'preferencesAndPriorities.preferences.additionalPayments',
                'preferencesAndPriorities.preferences.preferredBalloon',
                'primaryLender.lender.name',
            );

        Queue::assertNotPushed(SendBidDocumentToSign::class);
    });

    it('does not require preferred balloon when app loan type === personal loan', function () {
        Queue::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        $application->loan->save([
            'loan_type' => LoanType::unsecured()->value,
            'requested_balloon' => null,
        ]);

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'broker.brokerGroup.creditAuthDetails',
                'broker.brokerGroup.legalEntityName',
                'preferencesAndPriorities.preferences.preferredSettlement',
                'preferencesAndPriorities.preferences.additionalPayments',
                'primaryLender.lender.name',
            );

        Queue::assertNotPushed(SendBidDocumentToSign::class);
    });

    it('requires all liabilities to have an amount and frequency', function () {
        Queue::fake();

        $this->resolveActor('user')->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

        $actor = $this->resolveActor('user');

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
        ]), fn (Group $group) => $group->users()->attach($actor));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create([
                'group_id' => $group->id,
            ]);

        $application->loan()->update([
            'actual_term_months' => 27,
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
            'actual_monthly_payments' => 1234,
        ]);

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
                'client_additional_payments' => YesNo::Yes->value,
                'client_settlement' => Settlement::Days7->value,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
                'monthly_payment' => 1234,
            ])
        );

        FinancialObject::empty()
            ->addLiability(
                Liability::factory()->create(),
                Expense::factory()->create([
                    'payment_frequency' => null,
                ])
            )
            ->attachApplication($application);

        FinancialObject::empty()
            ->addLiability(
                Liability::factory()->create(),
                Expense::factory()->create([
                    'payment_frequency' => null,
                ])
            )
            ->attachApplication($application);

        Passport::actingAs($actor);

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]),
            [
                'cost' => 'A random cost',
                'customerStatedPriorities' => 'Some priorities',
                'customerStatedNeedsAndObjectives' => 'Some objectives',
                'customerPersonalCircumstances' => 'A personal circumstance',
                'otherRationaleOrComments' => 'Some other comments',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'Other',
                'payingReferralFees' => false,
                'referralPartnerName' => null,
                'referralFeeMethod' => null,
                'referralFeeEstimate' => null,
                'secondaryLenderReason' => 'secondary lender reason',
                'hasChangingCircumstances' => true,
                'changingCircumstancesDetails' => 'Changing job.',
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'broker.brokerGroup.creditAuthDetails',
                'broker.brokerGroup.legalEntityName',
                'liabilityPaymentFrequencies',
            );
    });

    it('validates secondary applicant address', function () {
        Queue::fake();
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
        ]), fn (Group $group) => $group->users()->attach($actor));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create([
                'group_id' => $group->id,
            ]);

        $secondaryPerson = $application->people()->save(
            Person::factory()->secondaryPerson()->make()
        );

        $part = $application->parts()->save(
            Part::factory()->individualPriority2()->make()
        );
        $part->parent()->associate($application->loan);
        $part->child()->associate($secondaryPerson);
        $part->save();

        expect($application->primaryApplicant()->current_address)->not->toBeNull();
        expect($secondaryPerson->current_address)->toBeNull();

        $application->loan()->update([
            'actual_term_months' => 27,
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
            'actual_monthly_payments' => 1234,
        ]);

        $application->loan_writer->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
                'client_additional_payments' => YesNo::Yes->value,
                'client_settlement' => Settlement::Days7->value,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
                'monthly_payment' => 1234,
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]),
            [
                'cost' => 'A random cost',
                'customerStatedPriorities' => 'Some priorities',
                'customerStatedNeedsAndObjectives' => 'Some objectives',
                'customerPersonalCircumstances' => 'A personal circumstance',
                'otherRationaleOrComments' => 'Some other comments',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'Other',
                'payingReferralFees' => false,
                'referralPartnerName' => null,
                'referralFeeMethod' => null,
                'referralFeeEstimate' => null,
                'secondaryLenderReason' => 'secondary lender reason',
                'hasChangingCircumstances' => true,
                'changingCircumstancesDetails' => 'Changing job.',
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'broker.brokerGroup.creditAuthDetails',
                'broker.brokerGroup.legalEntityName',
                'applicationParties.1.currentAddress',
            );

        Queue::assertNotPushed(SendBidDocumentToSign::class);
    });
});
