<?php

namespace Tests\Unit\Models;

use App\Documents\DataTransferObjects\Loan;
use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use Tests\TenantedTestCase;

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
                term: '84'
            ))->fingerprint(),
        ]);

        $this->assertFalse($disclosure->willBeVoid($lender, new Loan(
            term: '84',
            riskFee: 100,
            amountFinanced: 40_000,
            establishmentFee: 250,
            ppsrFee: 100,
            totalComission: 300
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
                term: '84'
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
            ))->fingerprint(),
        ]);

        $this->assertTrue(
            $disclosure->willBeVoid($lender, $newLoan($loan))
        );
    }

    public function loanChangeProvider(): array
    {
        return [
            'Amount financed' => [fn (Loan $loan) => $loan->with(amountFinanced: 20_000)],
            'Establishment fee' => [fn (Loan $loan) => $loan->with(establishmentFee: 200)],
            'Risk fee' => [fn (Loan $loan) => $loan->with(riskFee: 150)],
            'PPSR fee' => [fn (Loan $loan) => $loan->with(ppsrFee: 125)],
            'Total comission' => [fn (Loan $loan) => $loan->with(totalComission: 275)],
            'Term' => [fn (Loan $loan) => $loan->with(term: 72)],
            'Origination fee' => [fn (Loan $loan) => $loan->with(originationFee: 50)],
        ];
    }
}
