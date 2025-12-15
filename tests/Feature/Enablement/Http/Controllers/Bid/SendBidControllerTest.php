<?php

declare(strict_types=1);

use App\Documents\Jobs\SendBidDocumentToSign;
use App\Enablement\Http\Controllers\Bid\SendBidController;
use App\Enums\FinancialMethod;
use App\Enums\LenderSlug;
use App\Enums\Settlement;
use App\Enums\YesNo;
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
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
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

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $this->resolveActor('user')->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mycrm_id' => '123456',
        ]);

        $actor = $this->resolveActor('user');

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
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

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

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

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $actor = $this->resolveActor('user');

        $actor->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mycrm_id' => '123456',
        ]);

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
        ]), fn (Group $group) => $group->users()->attach($actor));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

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

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $actor = $this->resolveActor('user');

        $actor->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mycrm_id' => '123456',
        ]);

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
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

    it('does not require preferred balloon', function () {
        Queue::fake();

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $actor = $this->resolveActor('user');

        $actor->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mycrm_id' => '123456',
        ]);

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
        ]), fn (Group $group) => $group->users()->attach($actor));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create([
                'group_id' => $group->id,
            ]);

        $application->loan->update([
            'loan_type' => LoanType::unsecured()->value,
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
            'requested_balloon' => null,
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
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertCreated();

        Queue::assertPushed(SendBidDocumentToSign::class);
    });

    it('requires all liabilities to have an amount and frequency', function () {
        Queue::fake();

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $actor = $this->resolveActor('user');

        $actor->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mycrm_id' => '123456',
        ]);

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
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
            ->attachApplication($application)
            ->attachParty($application->people->first());

        FinancialObject::empty()
            ->addLiability(
                Liability::factory()->create(),
                Expense::factory()->create([
                    'payment_frequency' => null,
                ])
            )
            ->attachApplication($application)
            ->attachParty($application->people->first());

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
                'liabilityPaymentFrequencies',
            );
    });

    it('validates secondary applicant address', function () {
        Queue::fake();

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $actor = $this->resolveActor('user');

        $actor->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mycrm_id' => '123456',
        ]);

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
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
                'applicationParties.1.currentAddress',
            );

        Queue::assertNotPushed(SendBidDocumentToSign::class);
    });

    it('still generates when loan term is not in the standard option', function () {
        Queue::fake();

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $this->resolveActor('user')->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mycrm_id' => '123456',
        ]);

        $actor = $this->resolveActor('user');

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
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
                'loan_term' => 58,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
                'monthly_payment' => 1234,
                'loan_term' => 42,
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

    it('generates with the correct brokerage information coming from loan details', function () {
        Queue::fake();

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $broker = tap($this->resolveActor('user'))->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mycrm_id' => '123456',
        ]);

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
        ]), fn (Group $group) => $group->users()->attach($broker));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($broker)
            ->create([
                'group_id' => $group->id,
            ]);

        $application->loan->update([
            'actual_term_months' => 60,
            'actual_lender_id' => Lender::where('slug', LenderSlug::Wisr->value)->value('id'),
            'actual_broker_commission_inc_gst' => 375,
            'brokerage_method' => FinancialMethod::Dollar,
            'brokerage_percentage' => 2.5,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make([
                'client_additional_payments' => YesNo::Yes->value,
                'client_settlement' => Settlement::Days7->value,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Plenti',
                'monthly_payment' => 329.82,
                'loan_term' => 60,
                'brokerage_commission' => '550.00',
                'total_commission' => null,
            ])
        );

        actingAs($broker);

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
            ->assertCreated();

        expect($bid->refresh()->primary_lender)
            ->brokerage_commission->toBe('375.00');
    });

    it('excludes orphaned liabilities', function () {
        Queue::fake();

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
            GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
            GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
        ]);

        $actor = $this->resolveActor('user');

        $actor->update([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'mycrm_id' => '123456',
        ]);

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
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
                $liability1 = Liability::factory()->create(),
                Expense::factory()->create([
                    'payment_frequency' => null,
                ])
            )
            ->attachApplication($application);

        $liability1->people()->save(Person::factory()->create());

        FinancialObject::empty()
            ->addLiability(
                $liability2 = Liability::factory()->create(),
                Expense::factory()->create([
                    'payment_frequency' => 'Monthly',
                ])
            )
            ->attachApplication($application);

        $liability2->people()->save(Person::factory()->create());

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
            ->assertCreated();

        expect($application->liabilities()->whereNotOrphaned()->get())->toBeEmpty();
    });
});
