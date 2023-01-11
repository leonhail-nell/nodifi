<?php

namespace Tests\Unit\Lenders\SubmitApplication\Plenti;

use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Loan\Unsecured;
use Tests\TestCase;

/**
 * @group Lenders
 * @group SubmitApplication
 * @group SubmitApplicationDTO
 */
class UnsecuredLoanTest extends TestCase
{
    /** @test */
    public function it_correctly_formats_an_unsecured_loan()
    {
        tap((new Unsecured([
            'amount' => 5000,
            'purpose' => 'DebtConsolidation',
            'term' => 36,
            'purposeReason' => 'I will not be displayed',
        ]))->toArray(), function (array $data) {
            $this->assertArrayNotHasKey('purposeReason', $data);

            $this->assertSame(5000, $data['amount']);
            $this->assertSame('DebtConsolidation', $data['purpose']);
            $this->assertSame('36', $data['term']);
        });
    }

    /** @test */
    public function it_correctly_formats_an_unsecured_loan_for_other_purpose()
    {
        tap((new Unsecured([
            'amount' => 2001,
            'purpose' => 'Other',
            'term' => 12,
            'purposeReason' => 'I will be displayed',
        ]))->toArray(), function (array $data) {
            $this->assertSame(2001, $data['amount']);
            $this->assertSame('Other', $data['purpose']);
            $this->assertSame('12', $data['term']);
            $this->assertSame('I will be displayed', $data['purposeReason']);
        });
    }
}
