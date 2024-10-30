<?php

declare(strict_types=1);

use App\ApplicationForms\PreferencesAndPriorities\Data\Responses\PreferencesAndPrioritiesData;
use App\Enums\ConsumerAsset\CustomerPriority;
use App\Enums\LoanTerm;
use App\Enums\Settlement;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('authorises the endpoint', function () {
    Passport::actingAs($this->resolveActor('user'));

    $application = Application::factory()->create();

    getJson(route('api.v2.applications.forms.preferences-and-priorities.index', [
        'application' => $application->guid,
    ]))->assertForbidden();
});

it('returns the correct data with bid', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->withLoan()->withBid()->create([
        'owner_user_id' => $actor->id,
    ]);

    $application->loan->update([
        'requested_required_loan_amount' => 123_456.12,
        'requested_balloon' => 123.45,
        'personal_loan_reason' => PersonalLoanReason::taxDebt()->value,
        'requested_term_months' => LoanTerm::TERM_48_MONTHS->value,
        'budgeted_payment_amount' => 1500.12,
        'requested_payment_frequency' => Frequency::weekly()->value,
    ]);

    $application->bid->update([
        'client_settlement' => Settlement::Days7->value,
        'client_additional_payments' => YesNo::Yes->value,
        'client_lender_preference' => 'Foo bar blah blah',
        'why_this_lender' => 'Extra text',
        'customer_priorities' => collect([
            CustomerPriority::LowestRepayments,
            CustomerPriority::FastSettlement,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::LowEarlyPayoutFees,
        ]),
        'other_priorities' => 'Lorem ipsum',
    ]);

    getJson(route('api.v2.applications.forms.preferences-and-priorities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe('123456.12')
                ->preferences->preferredBalloon->value->toBe('123.45')
                ->preferences->personalLoanReason->toBe(PersonalLoanReason::taxDebt()->value)
                ->preferences->preferredSettlement->toBe(Settlement::Days7->value)
                ->preferences->preferredPayment->value->toBe('1500.12')
                ->preferences->preferredFrequency->toBe(Frequency::weekly()->value)
                ->preferences->additionalPayments->toBeTrue()
                ->preferences->preferredLender->toBe('Foo bar blah blah')
                ->preferences->lenderReason->toBe('Extra text')
                ->priorities->customerPriorities->toBe([
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ])
                ->priorities->otherCustomerPriorities->toBe('Lorem ipsum');
        });
});

it('returns the correct data with cpd', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->withLoan()->withCpd()->create([
        'owner_user_id' => $actor->id,
    ]);

    $application->owner->userSetting->update([
        'bid' => 0,
    ]);

    $application->loan->update([
        'requested_required_loan_amount' => 123_456.12,
        'requested_balloon' => 123.45,
        'personal_loan_reason' => PersonalLoanReason::taxDebt()->value,
        'requested_term_months' => LoanTerm::TERM_48_MONTHS->value,
        'budgeted_payment_amount' => 1500.12,
        'requested_payment_frequency' => Frequency::weekly()->value,
    ]);

    $application->creditProposalDisclosure->update([
        'client_settlement' => Settlement::Days7->value,
        'client_additional_payments' => YesNo::Yes->value,
        'client_lender_preference' => 'Foo bar blah blah',
        'why_this_lender' => 'Extra text',
        'customer_priorities' => collect([
            CustomerPriority::LowestRepayments,
            CustomerPriority::FastSettlement,
            CustomerPriority::MaximumPreapprovalLimit,
            CustomerPriority::LoanFlexibility,
            CustomerPriority::LowEarlyPayoutFees,
        ]),
        'other_priorities' => 'Lorem ipsum',
    ]);

    getJson(route('api.v2.applications.forms.preferences-and-priorities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe('123456.12')
                ->preferences->preferredBalloon->value->toBe('123.45')
                ->preferences->personalLoanReason->toBe(PersonalLoanReason::taxDebt()->value)
                ->preferences->preferredSettlement->toBe(Settlement::Days7->value)
                ->preferences->preferredPayment->value->toBe('1500.12')
                ->preferences->preferredFrequency->toBe(Frequency::weekly()->value)
                ->preferences->additionalPayments->toBeTrue()
                ->preferences->preferredLender->toBe('Foo bar blah blah')
                ->preferences->lenderReason->toBe('Extra text')
                ->priorities->customerPriorities->toBe([
                    CustomerPriority::LowestRepayments->value,
                    CustomerPriority::FastSettlement->value,
                    CustomerPriority::MaximumPreapprovalLimit->value,
                    CustomerPriority::LoanFlexibility->value,
                    CustomerPriority::LowEarlyPayoutFees->value,
                ])
                ->priorities->otherCustomerPriorities->toBe('Lorem ipsum');
        });
});

it('returns the correct data when bid or cpd and loan are empty', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    getJson(route('api.v2.applications.forms.preferences-and-priorities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe(null)
                ->preferences->preferredBalloon->value->toBe(null)
                ->preferences->personalLoanReason->toBe(null)
                ->preferences->preferredSettlement->toBe(null)
                ->preferences->preferredPayment->toBe(null)
                ->preferences->preferredFrequency->toBe(null)
                ->preferences->additionalPayments->toBeNull()
                ->preferences->preferredLender->toBe('')
                ->preferences->lenderReason->toBe('')
                ->priorities->customerPriorities->toBe([])
                ->priorities->otherCustomerPriorities->toBe('');
        });
});

it('returns the correct data when bid and loan fields are null', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->withLoan()->withBid()->create([
        'owner_user_id' => $actor->id,
    ]);

    $application->loan->update([
        'requested_required_loan_amount' => null,
        'requested_balloon' => null,
        'personal_loan_reason' => null,
        'requested_term_months' => null,
        'budgeted_payment_amount' => null,
        'requested_payment_frequency' => null,
    ]);

    $application->bid->update([
        'client_settlement' => null,
        'client_additional_payments' => null,
        'client_lender_preference' => null,
        'why_this_lender' => null,
        'customer_priorities_ratings' => null,
        'other_priorities' => null,
    ]);

    getJson(route('api.v2.applications.forms.preferences-and-priorities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe(null)
                ->preferences->preferredBalloon->value->toBe(null)
                ->preferences->personalLoanReason->toBe(null)
                ->preferences->preferredSettlement->toBe(null)
                ->preferences->preferredPayment->toBe(null)
                ->preferences->preferredFrequency->toBe(null)
                ->preferences->additionalPayments->toBeNull()
                ->preferences->preferredLender->toBe('')
                ->preferences->lenderReason->toBe('')
                ->priorities->customerPriorities->toBe([])
                ->priorities->otherCustomerPriorities->toBe('');
        });
});

it('returns the correct data when cpd and loan fields are null', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->withLoan()->withCpd()->create([
        'owner_user_id' => $actor->id,
    ]);

    $application->owner->userSetting->update([
        'bid' => 0,
    ]);

    $application->loan->update([
        'requested_required_loan_amount' => null,
        'requested_balloon' => null,
        'personal_loan_reason' => null,
        'requested_term_months' => null,
        'budgeted_payment_amount' => null,
        'requested_payment_frequency' => null,
    ]);

    $application->creditProposalDisclosure->update([
        'client_settlement' => null,
        'client_additional_payments' => null,
        'client_lender_preference' => null,
        'why_this_lender' => null,
        'priorities' => null,
        'other_priorities' => null,
    ]);

    getJson(route('api.v2.applications.forms.preferences-and-priorities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            expect($response)->toHaveDataStructure(PreferencesAndPrioritiesData::class);

            expect($response->json())
                ->preferences->preferredLoanAmount->value->toBe(null)
                ->preferences->preferredBalloon->value->toBe(null)
                ->preferences->personalLoanReason->toBe(null)
                ->preferences->preferredSettlement->toBe(null)
                ->preferences->preferredPayment->toBe(null)
                ->preferences->preferredFrequency->toBe(null)
                ->preferences->additionalPayments->toBeNull()
                ->preferences->preferredLender->toBe('')
                ->preferences->lenderReason->toBe('')
                ->priorities->customerPriorities->toBe([])
                ->priorities->otherCustomerPriorities->toBe('');
        });
});
