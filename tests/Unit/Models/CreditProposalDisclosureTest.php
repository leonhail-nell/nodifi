<?php

declare(strict_types=1);

use App\Documents\DataTransferObjects\Loan;
use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Models\Application as Models;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('DocumentGeneration', 'DocumentGeneration-CreditProposalDisclosure');

it('determines a credit proposal disclosure is current', function () {
    $current = Models\CreditProposalDisclosure::factory()->current()->create();
    $void = Models\CreditProposalDisclosure::factory()->void()->create();

    $this->assertTrue($current->isCurrent());
    $this->assertFalse($current->isVoid());
    $this->assertSame(1, Models\CreditProposalDisclosure::current()->count());

    $this->assertFalse($void->isCurrent());
    $this->assertTrue($void->isVoid());
    $this->assertSame(1, Models\CreditProposalDisclosure::query()->void()->count());
});

it('can void a credit proposal disclosure', function () {
    $disclosure = Models\CreditProposalDisclosure::factory()->current()->create();

    $disclosure->void();

    $this->assertSame(CreditProposalDisclosureStatus::Void, $disclosure->status);
});

it('determines record will not be void if no changes', function () {
    $lender = Models\Lender::firstWhere('slug', LenderSlug::Pepper);

    $disclosure = Models\CreditProposalDisclosure::factory()->current()->make([
        'lender_id' => $lender->id,
        'fingerprint' => (new Loan(
            amountFinanced: 40_000,
            establishmentFee: 250,
            riskFee: 100,
            ppsrFee: 100,
            totalComission: 300,
            term: 84,
            balloonAmount: 123,
            originationFee: 456,
            requestedBalloon: 789,
            requestedTerm: 72,
            requestedPaymentFrequency: 'Weekly',
            saleType: 'Dealer',
            budgetedPaymentAmount: 200,
        ))->fingerprint(),
    ]);

    $this->assertFalse($disclosure->willBeVoid($lender, new Loan(
        amountFinanced: 40_000,
        establishmentFee: 250,
        riskFee: 100,
        ppsrFee: 100,
        totalComission: 300,
        term: 84,
        balloonAmount: 123,
        originationFee: 456,
        requestedBalloon: 789,
        requestedTerm: 72,
        requestedPaymentFrequency: 'Weekly',
        saleType: 'Dealer',
        budgetedPaymentAmount: 200,
    )));
});

it('determines record will be void if lender changes', function () {
    $disclosure = Models\CreditProposalDisclosure::factory()->current()->make([
        'lender_id' => Models\Lender::where('slug', LenderSlug::Pepper)->value('id'),
        'fingerprint' => ($loan = new Loan(
            amountFinanced: 40_000,
            establishmentFee: 250,
            riskFee: 100,
            ppsrFee: 100,
            totalComission: 300,
            term: 84,
            balloonAmount: 123,
            originationFee: 456,
            requestedBalloon: 789,
            requestedTerm: 72,
            requestedPaymentFrequency: 'Weekly',
            saleType: 'Dealer',
            budgetedPaymentAmount: 200,
        ))->fingerprint(),
    ]);

    $this->assertTrue(
        $disclosure->willBeVoid(Models\Lender::firstWhere('slug', LenderSlug::Money3), $loan)
    );
});

/**
 * @param  (callable(\App\Documents\DataTransferObject\Loan): \App\Documents\DataTransferObjects\Loan)  $newLoan
 */
it('determines record will be void if loan changes', function (callable $newLoan) {
    $lender = Models\Lender::firstWhere('slug', LenderSlug::Pepper);

    $disclosure = Models\CreditProposalDisclosure::factory()->current()->make([
        'lender_id' => $lender->id,
        'fingerprint' => ($loan = new Loan(
            amountFinanced: 40_000,
            establishmentFee: 250,
            riskFee: 100,
            ppsrFee: 100,
            totalComission: 300,
            term: 84,
            balloonAmount: 123,
            originationFee: 456,
            requestedBalloon: 789,
            requestedTerm: 72,
            requestedPaymentFrequency: 'Weekly',
            saleType: 'Dealer',
            budgetedPaymentAmount: 200,
        ))->fingerprint(),
    ]);

    $this->assertTrue(
        $disclosure->willBeVoid($lender, $newLoan($loan))
    );
})->with('loanChangeProvider');

/**
 * @param  array<string, mixed>  $changes
 */
it('determines record will be void if credit proposal disclosure changes', function (array $changes) {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory()->pepper())->create();

    $disclosure = $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory()->current()->make([
            'lender_id' => $application->loan->actual_lender_id,
            'fingerprint' => ($loan = Loan::fromLoan($application->loan))->fingerprint(),
            'tmd_client_fit' => true,
            'tmd_client_recommendation_reason_other' => null,
            'referral_payment' => true,
            'referral_partner_name' => 'EB Finance',
            'referral_fee_estimate' => 250.00,
        ])
    );

    $this->assertTrue(
        $disclosure->willBeVoid($application->loan->actualLender, $loan, $changes)
    );
})->with('creditProposalDisclosureChangeProvider');

it('determines record will not be void if credit proposal disclosure has no changes', function () {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory()->pepper())->create();

    $disclosure = $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory()->current()->make([
            'lender_id' => $application->loan->actual_lender_id,
            'fingerprint' => ($loan = Loan::fromLoan($application->loan))->fingerprint(),
            'tmd_client_fit' => true,
            'tmd_client_recommendation_reason_other' => null,
            'referral_payment' => true,
            'referral_partner_name' => 'EB Finance',
            'referral_fee_estimate' => 250.00,
        ])
    );

    $this->assertFalse(
        $disclosure->willBeVoid($application->loan->actualLender, $loan, [
            'tmd_client_fit' => true,
            'tmd_client_recommendation_reason_other' => null,
            'referral_payment' => true,
            'referral_partner_name' => 'EB Finance',
            'referral_fee_estimate' => 250.00,
        ])
    );
});

it('handles the rendering for different estimate fee types', function (
    bool $hasPayment,
    ?ReferralHubFeeType $method,
    ?float $estimate,
    ?string $expected,
) {
    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->has(Models\Loan::factory()->pepper())->create();

    $disclosure = $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory()->current()->make([
            'lender_id' => $application->loan->actual_lender_id,
            'fingerprint' => (Loan::fromLoan($application->loan))->fingerprint(),
            'tmd_client_fit' => true,
            'tmd_client_recommendation_reason_other' => null,
            'referral_partner_name' => 'EB Finance',
            'referral_payment' => $hasPayment,
            'referral_fee_method' => $method?->value,
            'referral_fee_estimate' => $estimate,
        ])
    );

    expect($disclosure->formatted_referral_fee)->toBe($expected);
})->with([
    [
        'hasPayment' => true,
        'method' => ReferralHubFeeType::FlatFee,
        'estimate' => 250.00,
        'expected' => '$250.00',
    ],
    [
        'hasPayment' => true,
        'method' => ReferralHubFeeType::Percentage,
        'estimate' => 25.2,
        'expected' => '25.20%',
    ],
    [
        'hasPayment' => false,
        'method' => null,
        'estimate' => 250.00,
        'expected' => '$250.00',
    ],
]);

dataset('loanChangeProvider', function () {
    return [
        'Establishment fee' => [fn (Loan $loan) => $loan->with(establishmentFee: 200)],
        'Risk fee' => [fn (Loan $loan) => $loan->with(riskFee: 150)],
        'PPSR fee' => [fn (Loan $loan) => $loan->with(ppsrFee: 125)],
        'Total comission' => [fn (Loan $loan) => $loan->with(totalComission: 275)],
        'Term' => [fn (Loan $loan) => $loan->with(term: 72)],
        'Balloon amount' => [fn (Loan $loan) => $loan->with(balloonAmount: 234)],
        'Origination fee' => [fn (Loan $loan) => $loan->with(originationFee: 50)],
        'Requested balloon' => [fn (Loan $loan) => $loan->with(requestedBalloon: 890)],
        'Requested term' => [fn (Loan $loan) => $loan->with(requestedTerm: 84)],
        'Requested payment frequency' => [fn (Loan $loan) => $loan->with(requestedPaymentFrequency: 'Fortnightly')],
        'Sale type' => [fn (Loan $loan) => $loan->with(saleType: 'Private')],
        'Budgeted payment amount' => [fn (Loan $loan) => $loan->with(budgetedPaymentAmount: 300)],
    ];
});

dataset('creditProposalDisclosureChangeProvider', function () {
    return [
        'Lender' => [['lender_id' => 1]],
        'Client fit' => [['tmd_client_fit' => false]],
        'Client recommendation reason' => [['tmd_client_recommendation_reason' => 'Why not this loan? Why not this lender?']],
        'Referral payment' => [['referral_payment' => false]],
        'Referral partner' => [['referral_partner_name' => null]],
        'Referral fee' => [['referral_fee_estimate' => 0.00]],
    ];
});
