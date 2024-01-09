<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed\Income;
use Illuminate\Testing\Assert;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class NotEmployedIncomeTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider notEmployedIncomeProvider
     */
    public function it_correctly_maps_not_employed_income(string $kind, string $fieldPrefix): void
    {
        $income = new Income([
            "@{$fieldPrefix}Frequency" => 'Fortnightly',
            "@{$fieldPrefix}Amount" => 650.00,
        ]);

        Assert::assertArraySubset([
            'kind_id' => $kind,
            'net_monthly_amount' => 1408.00,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_handles_no_income_details(): void
    {
        $income = new Income;

        Assert::assertArraySubset([
            'kind_id' => null,
            'net_monthly_amount' => 0.00,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_monthly_amount(): void
    {
        $income = new Income([
            '@GovernmentBenefitsFrequency' => 'Fortnightly',
            '@GovernmentBenefitsAmount' => 650.00,
        ]);

        $this->assertSame(1408.33, $income->toMonthly());
    }

    /** @test */
    public function it_calculates_annual_amount(): void
    {
        $income = new Income([
            '@GovernmentBenefitsFrequency' => 'Fortnightly',
            '@GovernmentBenefitsAmount' => 650.00,
        ]);

        $this->assertSame(16900.00, $income->toAnnual());
    }

    public static function notEmployedIncomeProvider(): iterable
    {
        yield 'Government benefits' => ['12-2', 'GovernmentBenefits'];
        yield 'Newstart' => ['12-10', 'NetNewstartAllowance'];
        yield 'Other' => ['12-11', 'NetOtherIncome'];
        yield 'Private pension' => ['12-20', 'NetPrivatePension'];
        yield 'Superannuation' => ['12-22', 'NetSuperannuation'];
    }
}
