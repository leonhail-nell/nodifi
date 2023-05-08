<?php

namespace Tests\Unit\Lenders\SubmitApplication\Plenti;

use App\Lenders\Integrations\Plenti\DataTransferObjects\Debt\Unsecured;
use App\Nodifi\Enum\Values\Lookups\Plenti\DebtType;
use App\Nodifi\Enum\Values\Lookups\Plenti\Provider;
use Tests\TestCase;

/**
 * @group Lenders
 * @group SubmitApplication
 * @group SubmitApplicationDTO
 */
class UnsecuredDebtTest extends TestCase
{
    /** @test */
    public function it_correctly_formats_credit_card_debt(): void
    {
        tap((new Unsecured([
            'type' => DebtType::creditCard(),
            'balance' => 500,
            'limit' => 1000,
            'interestRate' => '11.5',
            'isConsolidated' => true,
            'isClosed' => true,
            'provider' => Provider::westpac(),
        ]))->toArray(), function ($data) {
            $this->assertSame('500', $data['balance']);
            $this->assertSame(11.5, $data['interestRate']);
            $this->assertTrue($data['isClosed']);
            $this->assertTrue($data['isConsolidated']);
            $this->assertSame('1000', $data['limit']);
            $this->assertSame('Westpac', $data['provider']);
            $this->assertSame('CreditCard', $data['type']);
        });
    }

    /** @test */
    public function it_correctly_formats_personal_loan_debt(): void
    {
        tap((new Unsecured([
            'type' => DebtType::personalLoan(),
            'balance' => 500,
            'claimedMonthlyRepayment' => 10,
            'interestRate' => '11.5',
        ]))->toArray(), function ($data) {
            $this->assertSame('500', $data['balance']);
            $this->assertSame(11.5, $data['interestRate']);
            $this->assertSame('10', $data['claimedMonthlyRepayment']);
            $this->assertSame('0', $data['limit']);
            $this->assertSame('PersonalLoan', $data['type']);
            $this->assertFalse($data['isClosed']);
            $this->assertFalse($data['isConsolidated']);

            $this->assertArrayNotHasKey('provider', $data);
        });
    }

    /** @test */
    public function it_correctly_formats_car_debt(): void
    {
        tap((new Unsecured([
            'type' => DebtType::car(),
            'balance' => 500,
            'claimedLoanAmount' => 50,
            'claimedMonthlyRepayment' => 10,
            'limit' => 1000,
            'interestRate' => '11.5',
        ]))->toArray(), function ($data) {
            $this->assertSame('500', $data['balance']);
            $this->assertSame(11.5, $data['interestRate']);
            $this->assertSame('10', $data['claimedMonthlyRepayment']);
            $this->assertSame('1000', $data['limit']);
            $this->assertSame('Car', $data['type']);
            $this->assertFalse($data['isClosed']);
            $this->assertFalse($data['isConsolidated']);

            $this->assertArrayNotHasKey('provider', $data);
        });
    }

    /** @test */
    public function it_correctly_formats_overdraft_debt(): void
    {
        tap((new Unsecured([
            'type' => DebtType::overdraft(),
            'balance' => 500,
            'limit' => 1000,
            'claimedMonthlyRepayment' => 10,
            'interestRate' => '11.5',
            'isConsolidated' => true,
            'isClosed' => true,
        ]))->toArray(), function ($data) {
            $this->assertSame('500', $data['balance']);
            $this->assertSame('1000', $data['limit']);
            $this->assertSame(11.5, $data['interestRate']);
            $this->assertSame('10', $data['claimedMonthlyRepayment']);
            $this->assertSame('Overdraft', $data['type']);
            $this->assertTrue($data['isClosed']);
            $this->assertTrue($data['isConsolidated']);

            $this->assertArrayNotHasKey('provider', $data);
        });
    }
}
