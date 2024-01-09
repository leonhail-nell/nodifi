<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Liability as FinanceOneLiability;
use App\Lenders\Integrations\FinanceOne\Enum\CreditFacility;
use App\Lenders\Integrations\FinanceOne\Enum\StandardLiability;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use App\Nodifi\Money\Money;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
class LiabilityTest extends ApplicationSubmissionTest
{
    /**
     * @test
     *
     * @dataProvider standardLiabilityProvider
     */
    public function it_correctly_maps_the_general_liability(
        string $standardLiability,
        string $expected
    ) {
        $business = $this->application->primaryBusiness();

        $business->liabilities()->save(
            Liability::factory()->create([
                'kind_id' => (string) LiabilityKind::$standardLiability(),
                'interest_rate' => 3.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'AMP',
                'amount_owing' => 4000,
            ])
        );

        $expense = $business->expenses()->save(
            Expense::factory()->mortgageOwner()->create()
        );

        $this->application->expenses()->save($expense);

        $liability = FinanceOneLiability::fromBusiness(
            $this->application->primaryBusiness()
        );

        $this->assertSame(StandardLiability::$expected(), $liability->general[0]->type);
        $this->assertEquals(Money::make(4000), $liability->general[0]->balance);
        $this->assertSame('AMP', $liability->general[0]->owedTo);
        $this->assertEquals(Money::make(0), $liability->general[0]->monthlyPayment);
    }

    /** @test */
    public function it_correctly_maps_the_creditFacilities_liability()
    {
        $business = $this->application->primaryBusiness();
        $business->liabilities()->save(
            Liability::factory()->creditCard()->create([
                'interest_rate' => 5,
                'to_be_paid_out' => 'No',
                'financial_institution' => 'Latitude',
                'credit_limit' => 80000,
                'amount_owing' => 1000,
            ])
        );
        $expense = $business->expenses()->save(
            Expense::factory()->fuelCard()->create()
        );

        $this->application->expenses()->save($expense);

        $liability = FinanceOneLiability::fromBusiness(
            $this->application->primaryBusiness()
        );

        $this->assertSame(CreditFacility::creditCard(), $liability->creditFacilities[0]->type);
        $this->assertEquals(Money::make(80000), $liability->creditFacilities[0]->creditLimit);
        $this->assertEquals(Money::make(1000), $liability->creditFacilities[0]->balance);
        $this->assertSame('Latitude', $liability->creditFacilities[0]->owedTo);

    }

    public function standardLiabilityProvider(): array
    {
        return [
            'Other Liability' => ['otherLiability', 'otherLiability'],
            'Mortgage' => ['mortgageInvestment', 'mortgage'],
            'Payday Loan' => ['payDayLoan', 'payDayLoan'],
        ];
    }

}
