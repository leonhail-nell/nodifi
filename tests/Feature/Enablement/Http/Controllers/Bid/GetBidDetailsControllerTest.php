<?php

declare(strict_types=1);

use App\Enablement\Data\Responses\BidDetailsData;
use App\Enablement\Http\Controllers\Bid\GetBidDetailsController;
use App\Enums\BidLenderType;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Lender;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetBidDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        getJson(route('api.v2.applications.enablement.bid.index', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('creates bid if one does not exist and gets details', function () {
        $actor = $this->resolveActor('user');

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.bid.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->assertJsonStructure([
                'primaryLender' => [
                    'lender',
                    'otherLenderName',
                    'requiredAmount',
                    'totalAmountFinanced',
                    'monthlyRepayment',
                    'loanReference',
                    'financeForBusinessPurpose',
                    'loanProduct',
                    'loanType',
                    'personalLoanReason',
                    'balloon',
                    'loanRate',
                    'baseRate',
                    'brokerageIncGst',
                    'paymentFrequency',
                    'paymentTerm',
                    'paymentTerms',
                    'monthlyAccountKeepingFee',
                    'totalCommission',
                    'lenderNotes',
                ],
                'secondaryLender' => [
                    'lender',
                    'loanTerm',
                    'balloon',
                    'baseRate',
                    'brokerageIncGst',
                    'paymentTerms',
                    'monthlyRepayment',
                    'monthlyAccountKeepingFee',
                    'originationFee',
                    'establishmentFee',
                    'riskFee',
                    'ppsrFee',
                ],
                'clientPreferences' => [
                    'loanAmount' => [
                        'value',
                        'currency',
                    ],
                    'term',
                    'payment' => [
                        'value',
                        'currency',
                    ],
                    'paymentFrequency',
                    'preferredLender',
                ],
                'fundingInsurance' => [
                    'establishmentFee',
                    'establishmentFeeFinanced',
                    'ppsrFee',
                    'ppsrFeeFinanced',
                    'riskFee',
                    'riskFeeFinanced',
                    'originationFee',
                    'originationFeeFinanced',
                    'otherBankFees',
                    'otherBankFeesFinanced',
                    'lenderRebate',
                    'totalBankFees',
                    'totalFinancedFees',
                    'totalUpfrontFees',
                    'nafBeforeInsurance',
                ],
                'priorities',
                'cost',
                'customerStatedPriorities',
                'customerStatedNeedsAndObjectives',
                'customerPersonalCircumstances',
                'otherRationaleOrComments',
                'meetsTargetMarketDetermination',
                'whyCustomerDoesNotMeetTargetMarket',
                'payingReferralFees',
                'referralPartnerName',
                'referralFeeMethod',
                'referralFeeEstimate',
                'secondaryLenderReason',
                'requestedBalloon',
                'documentSentAt',
            ]);

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
        ]);
        assertDatabaseCount('bids', 1);
    });

    it('gets bid details with primaryLender and secondaryLender', function () {
        $actor = $this->resolveActor('user');

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        $application->loan->actualLender()->associate(Lender::where('slug', LenderSlug::Pepper)->value('id'))->save();

        /** @var \App\Models\Application\Bid $bid */
        $bid = $application->bid()->save(
            Bid::factory()->make()
        );

        $lender = Lender::firstWhere('slug', LenderSlug::Plenti->value);

        $application->bid->bidLenders()->save(
            BidLender::make([
                'lender_type' => BidLenderType::Alternative,
                'lender_name' => $lender->name,
            ])
        );

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.bid.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->assertJsonStructure(BidDetailsData::structure());

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
        ]);
        assertDatabaseHas('bid_lenders', [
            'bid_id' => $bid->id,
        ]);
        assertDatabaseCount('bids', 1);
    });

    it('should not default paying referral fees and target market when created', function () {
        $actor = $this->resolveActor('user');

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.bid.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->meetsTargetMarket->toBeNull()
                ->payingReferralFees->toBeNull()
            );
    });
});
