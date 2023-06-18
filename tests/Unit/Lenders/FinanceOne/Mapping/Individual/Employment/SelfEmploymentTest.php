<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Employment;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Current\SelfEmployment as CurrentSelfEmployment;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\Previous\SelfEmployment as PreviousSelfEmployment;
use App\Lenders\Integrations\FinanceOne\Enum\EntityType;
use App\Models\Application\Address;
use App\Models\Application\Income;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class SelfEmploymentTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_correctly_maps_self_employed_employment(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $income = $this->application->incomes()->save(
            Income::factory()->secondarySelfEmployed()->make([
                'start_date' => '2011-02-21',
                'lender' => [
                    'financeOne' => [
                        'entityType' => EntityType::soleTrader(),
                    ],
                ],
                'job_title' => 'Dev',
                'business_name' => 'Test Company',
                'abn' => '19125415321',
                'nature_of_business' => 'IT',
                'income_situation' => $incomeSituation,
                'end_date' => $endDate,
            ])
        );

        $selfEmployed = $class::fromIncome($income)->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $selfEmployed,
                ['entity.address']
            )
        );

        $this->assertIsObject($selfEmployed['entity']['address']);
        $this->assertEmpty((array) $selfEmployed['entity']['address']);
    }

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_set_the_address_if_self_employed_income_has_address(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $income = $this->application->incomes()->save(
            Income::factory()->secondarySelfEmployed()->make([
                'lender' => [
                    'financeOne' => [
                        'entityType' => EntityType::soleTrader(),
                    ],
                ],
                'income_situation' => $incomeSituation,
                'end_date' => $endDate,
            ])
        );

        Address::factory()->create()->incomes()->save($income);

        $this->assertNotEmpty($class::fromIncome($income)->toArray()['entity']['address']);
    }

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_set_the_entity_if_income_is_self_employed(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $income = $this->application->incomes()->save(
            Income::factory()->secondarySelfEmployed()->make([
                'lender' => [
                    'financeOne' => [
                        'entityType' => EntityType::soleTrader(),
                    ],
                ],
                'income_situation' => $incomeSituation,
                'end_date' => $endDate,
            ])
        );

        Address::factory()->create()->incomes()->save($income);

        $this->assertNotEmpty($class::fromIncome($income)->toArray()['entity']);
    }

    /**
     * @test
     *
     * @dataProvider employmentProvider
     */
    public function it_set_the_address_to_null_if_self_employed_income_has_no_address(
        string $incomeSituation,
        ?string $endDate,
        $class
    ) {
        $income = $this->application->incomes()->save(
            Income::factory()->secondarySelfEmployed()->make([
                'lender' => [
                    'financeOne' => [
                        'entityType' => EntityType::soleTrader(),
                    ],
                ],
                'income_situation' => $incomeSituation,
                'end_date' => $endDate,
            ])
        );

        $this->assertIsObject($class::fromIncome($income)->toArray()['entity']['address']);
        $this->assertEmpty((array) $class::fromIncome($income)->toArray()['entity']['address']);
    }

    /** @test */
    public function it_set_the_end_date_to_null_if_current_income()
    {
        $income = $this->application->incomes()->save(
            Income::factory()->secondarySelfEmployed()->make([
                'lender' => [
                    'financeOne' => [
                        'entityType' => EntityType::soleTrader(),
                    ],
                ],
                'income_situation' => 'current',
                'end_date' => '2022-12-11',
            ])
        );

        $this->assertNull(CurrentSelfEmployment::fromIncome($income)->toArray()['endDate']);
    }

    /** @test */
    public function it_returns_nature_of_business_in_occupation_if_self_employed()
    {
        $income = $this->application->incomes()->save(
            Income::factory()->secondarySelfEmployed()->make([
                'lender' => [
                    'financeOne' => [
                        'entityType' => EntityType::soleTrader(),
                    ],
                ],
                'income_situation' => 'current',
                'end_date' => '2022-12-11',
                'job_title' => 'Dev',
                'business_name' => 'Test Company',
                'abn' => '19125415321',
                'nature_of_business' => 'IT',
            ])
        );

        $this->assertSame($income->nature_of_business, CurrentSelfEmployment::fromIncome($income)->toArray()['occupation']);
    }

    public function employmentProvider(): array
    {
        return [
            'Current Income' => ['current', null, CurrentSelfEmployment::class],
            'Previous Income' => ['previous', '2021-02-01', PreviousSelfEmployment::class],
        ];
    }
}
