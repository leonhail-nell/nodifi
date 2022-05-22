<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Enum\LivingExpenseCategory;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class LivingExpenseTest extends MappingTest
{
    /**
     * @test
     * @dataProvider livingExpenseProvider
     */
    public function it_calculates_monthly_expense(
        string $frequency,
        LivingExpenseCategory $category,
        float $amount,
        string $expectedColumn,
        float $expectedValue
    ) {
        $livingExpense = new LivingExpense([
            '@Amount' => $amount,
            '@Category' => $category,
            '@Frequency' => $frequency,
        ]);

        $this->assertSame([
            $expectedColumn => $expectedValue,
        ], $livingExpense->toNodifi());

        $this->assertSame($expectedValue, $livingExpense->toMonthly());
    }

    public function livingExpenseProvider(): iterable
    {
        yield 'Daily internet' => [
            'Daily',
            LivingExpenseCategory::telephoneInternetPayTVAndMediaStreamingSubscriptions(),
            2.00,
            'living_tv_and_communications',
            60.83,
        ];
        yield 'Fortnightly repayment personal care' => [
            'Fortnightly',
            LivingExpenseCategory::clothingAndPersonalCare(),
            100.00,
            'living_food_and_clothing',
            216.67,
        ];
        yield 'Half Yearly pet care' => [
            'Half Yearly',
            LivingExpenseCategory::petCare(),
            250.00,
            'living_lifestyle',
            41.67,
        ];
        yield 'Monthly health insurance' => [
            'Monthly',
            LivingExpenseCategory::healthInsurance(),
            425.00,
            'living_insurance',
            425.00,
        ];
        yield 'One Off private school tuition' => [
            'One Off',
            LivingExpenseCategory::privateSchoolingAndTuition(),
            1000.00,
            'living_education',
            83.33,
        ];
        yield 'Quarterly rates' => [
            'Quarterly',
            LivingExpenseCategory::ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts(),
            400.00,
            'living_utilities_and_rates',
            133.33,
        ];
        yield 'Weekly groceries' => [
            'Weekly',
            LivingExpenseCategory::groceries(),
            250.00,
            'living_food_and_clothing',
            1083.33,
        ];
        yield 'Yearly insurance' => [
            'Yearly',
            LivingExpenseCategory::insurance(),
            2100.00,
            'living_insurance',
            175.00,
        ];
    }
}
