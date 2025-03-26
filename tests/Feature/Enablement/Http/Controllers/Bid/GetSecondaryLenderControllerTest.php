<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\Bid\GetSecondaryLenderController;
use App\Enums\BidLenderType;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Lender;
use App\Nodifi\Money\Money;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetSecondaryLenderController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($this->resolveActor('user'))->id,
            ]);

        getJson(route('api.v2.applications.enablement.bid.secondary-lender.index', [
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

        getJson(route('api.v2.applications.enablement.bid.secondary-lender.index', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();
    });

    it('gets secondary bid lender', function () {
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

        /** @var \App\Models\Application\Bid $bid */
        $bid = $application->bid()->save(
            Bid::factory()->make()
        );

        $lender = Lender::firstWhere('slug', LenderSlug::Plenti->value);

        $bid->bidLenders()->save(
            $bidLender = BidLender::factory()->make([
                'lender_type' => BidLenderType::Alternative,
                'lender_name' => $lender->name,
            ])
        );

        getJson(route('api.v2.applications.enablement.bid.secondary-lender.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->assertJson([
                'requiredLoanAmount' => [
                    'value' => $bidLender->required_loan_amount,
                    'currency' => Money::make($bidLender->required_loan_amount)->toDollars(),
                ],
                'lender' => [
                    'id' => $lender->id,
                    'name' => $lender->name,
                    'slug' => $lender->slug,
                ],
                'loanTerm' => (string) $bidLender->loan_term,
                'balloon' => [
                    'value' => $bidLender->balloon_amount,
                    'currency' => Money::make($bidLender->balloon_amount)->toDollars(),
                ],
                'customerRate' => $bidLender->customer_rate,
                'baseRate' => $bidLender->base_rate,
                'brokerageIncGst' => [
                    'value' => $bidLender->brokerage_commission,
                    'currency' => Money::make($bidLender->brokerage_commission)->toDollars(),
                ],
                'paymentTerms' => $bidLender->payment_terms,
                'monthlyRepayment' => [
                    'value' => $bidLender->monthly_payment,
                    'currency' => Money::make($bidLender->monthly_payment)->toDollars(),
                ],
                'monthlyAccountKeepingFee' => [
                    'value' => $bidLender->monthly_account_fee,
                    'currency' => Money::make($bidLender->monthly_account_fee)->toDollars(),
                ],
                'originationFee' => [
                    'value' => $bidLender->origination_fee,
                    'currency' => Money::make($bidLender->origination_fee)->toDollars(),
                ],
                'establishmentFee' => [
                    'value' => $bidLender->establishment_fee,
                    'currency' => Money::make($bidLender->establishment_fee)->toDollars(),
                ],
                'riskFee' => [
                    'value' => $bidLender->risk_fee,
                    'currency' => Money::make($bidLender->risk_fee)->toDollars(),
                ],
                'ppsrFee' => [
                    'value' => $bidLender->ppsr_fee,
                    'currency' => Money::make($bidLender->ppsr_fee)->toDollars(),
                ],
            ]);
    });
});
