<?php

namespace Tests\Unit\Lenders\SubmitApplication\Plenti;

use App\Nodifi\Enum\Values\Lookups\Plenti\DebtType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Debt\Secured;
use Tests\TestCase;

/**
 * @group Lenders
 * @group SubmitApplication
 * @group SubmitApplicationDTO
 */
class SecuredDebtTest extends TestCase
{
    /** @test */
    public function it_correctly_formats_credit_card_debt()
    {
        tap((new Secured([
            'type' => DebtType::creditCard(),
            'balance' => 500,
            'payoffFullEveryMonth' => true,
            'limit' => 1000,
        ]))->toArray(), function ($data) {
            $this->assertSame('500', $data['balance']);
            $this->assertSame('1000', $data['limit']);
            $this->assertTrue($data['payoffFullEveryMonth']);
            $this->assertSame('CreditCard', $data['type']);
        });
    }

    /** @test */
    public function it_correctly_formats_personal_loan_debt()
    {
        tap((new Secured([
            'type' => DebtType::personalLoan(),
            'balance' => 500,
            'claimedMonthlyRepayment' => 10,
            'limit' => 1000,
            'claimedLoanAmount' => 50,
        ]))->toArray(), function ($data) {
            $this->assertSame('500', $data['balance']);
            $this->assertSame('10', $data['claimedMonthlyRepayment']);
            $this->assertSame('PersonalLoan', $data['type']);
            $this->assertSame('1000', $data['limit']);
            $this->assertSame('50', $data['claimedLoanAmount']);
        });
    }
}
