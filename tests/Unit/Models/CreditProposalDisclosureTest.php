<?php

namespace Tests\Unit\Models;

use App\Documents\DataTransferObjects\Loan;
use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-CreditProposalDisclosure
 */
class CreditProposalDisclosureTest extends TenantedTestCase
{
    /** @test */
    public function it_determines_a_credit_proposal_disclosure_is_current()
    {
        $current = Models\CreditProposalDisclosure::factory()->current()->create();
        $void = Models\CreditProposalDisclosure::factory()->void()->create();

        $this->assertTrue($current->isCurrent());
        $this->assertFalse($current->isVoid());
        $this->assertSame(1, Models\CreditProposalDisclosure::current()->count());

        $this->assertFalse($void->isCurrent());
        $this->assertTrue($void->isVoid());
        $this->assertSame(1, Models\CreditProposalDisclosure::query()->void()->count());
    }

    /** @test */
    public function it_can_void_a_credit_proposal_disclosure()
    {
        $disclosure = Models\CreditProposalDisclosure::factory()->current()->create();

        $disclosure->void();

        $this->assertSame(CreditProposalDisclosureStatus::Void, $disclosure->status);
    }

    /** @test */
    public function it_determines_record_will_not_be_void_if_no_changes()
    {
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
    }

    /** @test */
    public function it_determines_record_will_be_void_if_lender_changes()
    {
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
    }

    /**
     * @test
     *
     * @dataProvider loanChangeProvider
     *
     * @param  (callable(\App\Documents\DataTransferObject\Loan): \App\Documents\DataTransferObjects\Loan)  $newLoan
     */
    public function it_determines_record_will_be_void_if_loan_changes(callable $newLoan)
    {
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
    }

    /**
     * @test
     *
     * @dataProvider creditProposalDisclosureChangeProvider
     *
     * @param  array<string, mixed>  $changes
     */
    public function it_determines_record_will_be_void_if_credit_proposal_disclosure_changes(array $changes)
    {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory()->pepper())->create();

        $disclosure = $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current()->make([
                'lender_id' => $application->loan->actual_lender_id,
                'fingerprint' => ($loan = Loan::fromLoan($application->loan))->fingerprint(),
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => null,
                'referral_payment' => true,
                'referral_partner_name' => 'EB Finance',
                'referral_fee_estimate' => 250.00,
            ])
        );

        $this->assertTrue(
            $disclosure->willBeVoid($application->loan->actualLender, $loan, $changes)
        );
    }

    /** @test */
    public function it_determines_record_will_not_be_void_if_credit_proposal_disclosure_has_no_changes()
    {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory()->pepper())->create();

        $disclosure = $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current()->make([
                'lender_id' => $application->loan->actual_lender_id,
                'fingerprint' => ($loan = Loan::fromLoan($application->loan))->fingerprint(),
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => null,
                'referral_payment' => true,
                'referral_partner_name' => 'EB Finance',
                'referral_fee_estimate' => 250.00,
            ])
        );

        $this->assertFalse(
            $disclosure->willBeVoid($application->loan->actualLender, $loan, [
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => null,
                'referral_payment' => true,
                'referral_partner_name' => 'EB Finance',
                'referral_fee_estimate' => 250.00,
            ])
        );
    }

    public function loanChangeProvider(): array
    {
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
    }

    public function creditProposalDisclosureChangeProvider(): array
    {
        return [
            'Lender' => [['lender_id' => 1]],
            'Client fit' => [['tmd_client_fit' => false]],
            'Client recommendation reason' => [['tmd_client_recommendation_reason' => 'Why not this loan? Why not this lender?']],
            'Referral payment' => [['referral_payment' => false]],
            'Referral partner' => [['referral_partner_name' => null]],
            'Referral fee' => [['referral_fee_estimate' => 0.00]],
        ];
    }
}
