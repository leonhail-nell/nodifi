<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\Bid\UpdateSecondaryLenderController;
use App\Enums\LenderSlug;
use App\Enums\LoanTerm;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\PaymentTerm;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateSecondaryLenderController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($this->resolveActor('user'))->id,
            ]);

        patchJson(route('api.v2.applications.enablement.bid.secondary-lender.update', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('returns forbidden when application does not require bid', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        patchJson(route('api.v2.applications.enablement.bid.secondary-lender.update', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();
    });

    it('creates BID and Bid lender if no BID or Bid lender exists', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        patchJson(route('api.v2.applications.enablement.bid.secondary-lender.update', [
            'application' => $application->guid,
        ]))
            ->assertNoContent();

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
        ]);
        assertDatabaseCount('bids', 1);
        assertDatabaseHas('bid_lenders', [
            'bid_id' => $application->bid->id,
        ]);
        assertDatabaseCount('bid_lenders', 1);
    });

    it('updates existing bid and creates bid lender', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->has(Bid::factory())
            ->owned($actor)
            ->create();

        Passport::actingAs($actor);

        patchJson(route('api.v2.applications.enablement.bid.secondary-lender.update', [
            'application' => $application->guid,
        ]))
            ->assertNoContent();

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
        ]);
        assertDatabaseCount('bids', 1);
        assertDatabaseHas('bid_lenders', [
            'bid_id' => $application->bid->id,
        ]);
        assertDatabaseCount('bid_lenders', 1);
    });

    it('updates existing bid and bid lender', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->has(BidLender::factory())
            ->owned($actor)
            ->create();

        Passport::actingAs($actor);

        patchJson(route('api.v2.applications.enablement.bid.secondary-lender.update', [
            'application' => $application->guid,
        ]), [
            'requiredLoanAmount' => '20000',
            'lender' => Lender::firstWhere('slug', LenderSlug::Plenti->value)->id,
            'loanTerm' => LoanTerm::TERM_12_MONTHS->value,
            'balloon' => '700',
            'customerRate' => '2.5',
            'baseRate' => '5.5',
            'brokerage' => '1000',
            'paymentTerms' => PaymentTerm::inAdvance()->value,
            'monthlyRepayment' => '600',
            'monthlyAccountFees' => '9.9',
            'monthlyAccountFee' => '15',
            'originationFee' => '200',
            'establishmentFee' => '300',
            'riskFee' => '100',
            'ppsrFee' => '50',
        ])
            ->assertNoContent();

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
        ]);
        assertDatabaseCount('bids', 1);
        assertDatabaseHas('bid_lenders', [
            'bid_id' => $application->bid->id,
            'required_loan_amount' => '20000.00',
            'lender_name' => Lender::firstWhere('name', LenderSlug::Plenti->value)->name,
            'loan_term' => (string) LoanTerm::TERM_12_MONTHS->value,
            'balloon_amount' => '700.00',
            'customer_rate' => '2.50',
            'base_rate' => '5.50',
            'brokerage_commission' => '1000.00',
            'payment_terms' => PaymentTerm::inAdvance()->value,
            'monthly_payment' => '600.00',
            'monthly_account_fee' => '9.90',
            'origination_fee' => '200.00',
            'establishment_fee' => '300.00',
            'risk_fee' => '100.00',
            'ppsr_fee' => '50.00',
        ]);
        assertDatabaseCount('bid_lenders', 1);
    });
});
