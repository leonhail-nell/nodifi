<?php

declare(strict_types=1);

use App\Enablement\Data\Responses\CpddDetailsData;
use App\Enablement\Http\Controllers\Cpdd\GetCpddDetailsController;
use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetCpddDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        getJson(route('api.v2.applications.enablement.cpdd.index', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('creates CPDD if one does not exist and gets details', function () {
        $actor = $this->resolveActor('user');

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.cpdd.index', [
            'application' => $application->guid,
        ]))
            ->assertJsonStructure([
                'primaryLender' => [
                    'lender',
                    'otherLenderName',
                    'requiredAmount' => [
                        'value',
                        'currency',
                    ],
                    'totalAmountFinanced' => [
                        'value',
                        'currency',
                    ],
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
                'recommendationReason',
                'meetsTargetMarket',
                'whyDoesNotMeetTargetMarket',
                'payingReferralFees',
                'referralPartnerName',
                'referralFeeMethod',
                'referralFeeEstimate',
                'documentSent',
                'requestedBalloon',
            ]);

        assertDatabaseHas('credit_proposal_disclosures', [
            'application_id' => $application->id,
            'status' => CreditProposalDisclosureStatus::Current->name,
        ]);
        assertDatabaseCount('credit_proposal_disclosures', 1);
    });

    it('gets cpdd details with primaryLender and credit proposal disclosure', function () {
        $actor = $this->resolveActor('user');

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->has(CreditProposalDisclosure::factory([
                'lender_id' => $lender = Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'sent_at' => Date::now(),
            ])->current())
            ->owned($this->resolveActor('user'))
            ->create();

        $application->loan->actualLender()->associate($lender)->save();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.cpdd.index', [
            'application' => $application->guid,
        ]))
            ->assertJsonStructure(CpddDetailsData::structure());

        assertDatabaseHas('credit_proposal_disclosures', [
            'application_id' => $application->id,
            'status' => CreditProposalDisclosureStatus::Current->name,
        ]);
        assertDatabaseCount('credit_proposal_disclosures', 1);
    });

    it('gets cpdd details with referred by group and actual partner split values if they exist', function () {
        $actor = $this->resolveActor('user');

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->has(CreditProposalDisclosure::factory([
                'lender_id' => $lender = Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'referral_partner_name' => 'Test Referral Partner',
                'referral_fee_estimate' => 1000,
                'referral_fee_method' => ReferralHubFeeType::FlatFee,
                'referral_payment' => true,
            ])->current())
            ->create();

        $application->loan->actualLender()->associate($lender)->save();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.cpdd.index', [
            'application' => $application->guid,
        ]))
            ->assertJsonStructure(CpddDetailsData::structure())
            ->assertJson([
                'referralPartnerName' => 'Test Referral Partner',
                'referralFeeEstimate' => 1000,
                'payingReferralFees' => true,
            ]);
    });

    it('should not default paying referral fees and target market when created', function () {
        $actor = $this->resolveActor('user');

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.cpdd.index', [
            'application' => $application->guid,
        ]))
            ->ray()
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->meetsTargetMarket->toBeNull()
                    ->payingReferralFees->toBeNull()
            );

        assertDatabaseCount('credit_proposal_disclosures', 1);
    });
});
