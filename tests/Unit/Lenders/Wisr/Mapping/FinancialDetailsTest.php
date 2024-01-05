<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\CreditCard;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\LivingExpensesMonthly;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\NonTaxableIncome;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\OtherIncome;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\PersonalLoan;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\Rent;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\TaxableIncome;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\FinancialDetails;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Asset as AssetKind;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class FinancialDetailsTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_taxable_income_details(): void
    {
        $this->assertMatchesJsonSnapshot(
            TaxableIncome::fromModel($this->traveler->getApplication()->getPrimaryPerson())->toArray()
        );
    }

    /** @test */
    public function it_excludes_centrelink_for_taxable_income(): void
    {
        $person = Application::factory()->create()->people()->save(
            Person::factory()->primaryPerson()->make()
        );
        $person->incomes()->save(
            Income::factory()->currentSelfEmployed()->make([
                'gross_annual_income' => 654321.0,
            ])
        );
        $person->incomes()->save(
            Income::factory()->secondaryAgePension()->make([
                'gross_annual_income' => 123456.0,
            ])
        );

        $taxableIncome = TaxableIncome::fromModel($person)->toArray();

        $this->assertCount(1, $taxableIncome['income']);
        $this->assertEquals(654321.0, Arr::first($taxableIncome['income'])['incomeAmount']);
        $this->assertEquals('Self-Employed', Arr::first($taxableIncome['income'])['incomeDescription']);
    }

    /** @test */
    public function it_handles_non_taxable_income_details(): void
    {
        $person = $this->traveler->getApplication()->getPrimaryPerson();
        $person->incomes()->save(
            Income::factory()->secondaryAgePension()->make([
                'gross_annual_income' => 123456.0,
                'benefit_amount' => 25000,
            ])
        );

        $this->assertMatchesJsonSnapshot(
            NonTaxableIncome::fromModel($person)->toArray()
        );
    }

    /** @test */
    public function it_includes_centrelink_for_non_taxable_income(): void
    {
        $person = Application::factory()->create()->people()->save(
            Person::factory()->primaryPerson()->make()
        );
        $person->incomes()->save(
            Income::factory()->currentSelfEmployed()->make([
                'gross_annual_income' => 654321.0,
                'benefit_amount' => 21000,
            ])
        );
        $person->incomes()->save(
            Income::factory()->secondaryAgePension()->make([
                'gross_annual_income' => 123456.0,
                'benefit_amount' => 22500,
            ])
        );

        $nonTaxableIncome = NonTaxableIncome::fromModel($person)->toArray();

        $this->assertCount(1, $nonTaxableIncome['income']);
        $this->assertEquals(22500.0, Arr::first($nonTaxableIncome['income'])['incomeAmount']);
        $this->assertEquals('Age Pension', Arr::first($nonTaxableIncome['income'])['incomeDescription']);
    }

    /** @test */
    public function it_handles_credit_card_details(): void
    {
        $this->assertMatchesJsonSnapshot(
            CreditCard::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->liabilities->first->isCreditCard(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_asset_details(): void
    {
        $this->assertMatchesJsonSnapshot(
            AssetDetails::fromModel($this->traveler->getApplication()->getPrimaryPerson())->toArray()
        );
    }

    /**
     * @test
     *
     * @dataProvider assetGroupProvider
     */
    public function it_correctly_computes_sum_value(callable $kind, int $value, string $assetGroup, string $assertion): void
    {
        $person = Application::factory()->create()->people()->save(
            Person::factory()->primaryPerson()->make()
        );
        $asset = $person->assets()->save(
            Asset::factory()->make([
                'kind_id' => $kind(),
                'asset_value' => $value,
            ])
        );

        $assetDetails = AssetDetails::fromModel($person)->toArray();

        $this->assertTrue($asset->{$assertion}());
        $this->assertEquals($value, $assetDetails[$assetGroup]);
    }

    /** @test */
    public function it_handles_living_expenses_monthly_details(): void
    {
        $this->assertMatchesJsonSnapshot(
            LivingExpensesMonthly::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->expenses->first->isLivingExpenses(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_personal_loans_details(): void
    {
        $this->assertMatchesJsonSnapshot(
            PersonalLoan::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->liabilities->filter->isUnsecuredPersonalLoan()->first(),
            )->toArray()
        );
    }

    /**
     * @test
     *
     * @dataProvider nonMonthlyFrequencyProvider
     */
    public function it_normalises_non_monthly_repayment_amount_for_personal_loans(string $frequency, float $amount, float $expected): void
    {
        $liability = $this->traveler->getApplication()->getPrimaryPerson()->liabilities->filter->isUnsecuredPersonalLoan()->first();
        $liability->expenses->first()->update([
            'payment_amount' => $amount,
            'payment_frequency' => $frequency,
        ]);

        $personalLoan = PersonalLoan::fromModel($liability)->toArray();

        $this->assertEquals($expected, $personalLoan['repaymentAmount']);
    }

    /** @test */
    public function it_handles_rent_details(): void
    {
        $this->assertMatchesJsonSnapshot(
            Rent::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->expenses->first->isRental(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_other_income_details(): void
    {
        $this->assertMatchesJsonSnapshot(
            OtherIncome::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isSecondary(),
            )->toArray()
        );
    }

    /** @test */
    public function it_normalises_non_monthly_repayment_amount_for_other_income(): void
    {
        $income = $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isSecondary();
        $income->update([
            'kind_id' => IncomeKind::agePension(),
            'gross_annual_income' => 130.00,
            'benefit_amount' => 120.00,
        ]);

        $otherIncome = OtherIncome::fromModel($income)->toArray();

        $this->assertEquals(10.0, $otherIncome['amount']);
    }

    /**
     * @test
     *
     * @dataProvider liabilityProvider
     */
    public function it_handles_non_real_estate_and_credit_card_liabilities_as_personal_loan(string $kind, int $expected): void
    {
        $person = $this->traveler->getApplication()->getPrimaryPerson();
        $person->liabilities()->delete();
        $person->liabilities()->save(
            Liability::factory()->make([
                'kind_id' => LiabilityKind::$kind(),
            ])
        );

        $details = FinancialDetails::fromModel($person)->toArray();

        $this->assertEquals($expected, count($details['personalLoans']));
    }

    /** @test */
    public function it_defaults_financial_institution_to_NA_when_empty(): void
    {
        $person = $this->traveler->getApplication()->getPrimaryPerson();
        $person->liabilities()->delete();
        $person->liabilities()->save(
            Liability::factory()->make([
                'kind_id' => LiabilityKind::HECSHELP(),
                'financial_institution' => null,
            ])
        );

        $details = FinancialDetails::fromModel($person)->toArray();

        $this->assertSame('N/A', $details['personalLoans'][0]['financialInstitution']);
    }

    /** @test */
    public function it_returns_benefit_amount_if_gross_annual_income_is_null_for_other_income(): void
    {
        $person = $this->traveler->getApplication()->getPrimaryPerson();
        $person->incomes()->delete();
        $person->incomes()->save(
            Income::factory()->secondaryAgePension()->make([
                'gross_annual_income' => 0,
                'benefit_amount' => 500,
            ])
        );

        $this->assertSame(41.67, FinancialDetails::fromModel($person)->toArray()['otherIncome'][0]['amount']);
    }

    /** @test */
    public function it_returns_benefit_amount_if_gross_annual_income_is_null_for_non_taxable_income(): void
    {
        $person = $this->traveler->getApplication()->getPrimaryPerson();
        $person->incomes()->delete();
        $person->incomes()->save(
            Income::factory()->centrelink()->make([
                'gross_annual_income' => 0,
                'benefit_amount' => 500,
            ])
        );

        $this->assertSame(500.0, FinancialDetails::fromModel($person)->toArray()['nonTaxableIncome']['income'][0]['incomeAmount']);
    }

    public function nonMonthlyFrequencyProvider(): iterable
    {
        return [
            'Daily' => ['Daily', 1.00, 30.42],
            'Weekly' => ['Weekly', 7.00, 30.33],
            'Fortnightly' => ['Fortnightly', 14.00, 30.33],
            'Monthly' => ['Monthly', 30.00, 30.00],
            'Quarterly' => ['Quarterly', 90.00, 30.00],
            'Half-Yearly' => ['Half-Yearly', 182.00, 30.33],
            'Annual' => ['Annual', 365.00, 30.42],
        ];
    }

    public function assetGroupProvider(): array
    {
        return [
            'Home contents' => [fn () => AssetKind::homeContents(), 1234, 'homeContents', 'isHomeContents'],
            'Personal account' => [fn () => AssetKind::personalAccount(), 4567, 'savings', 'isSavings'],
            'Shares' => [fn () => AssetKind::shares(), 7891, 'shares', 'isShares'],
            'Industrial plant' => [fn () => AssetKind::industrialPlantLathesEtc(), 6547, 'otherAssets', 'isOther'],
            'Superannuation' => [fn () => AssetKind::superannuation(), 9875, 'superannuation', 'isSuperannuation'],
            'Motor Vehicle' => [fn () => AssetKind::motorVehicle(), 4321, 'vehicles', 'isVehicle'],
        ];
    }

    public function liabilityProvider(): array
    {
        return [
            'Interest-Free (non-card)' => ['interestFreeNonCard', 1],
            'Loan as Guarantor' => ['loanAsGuarantor', 1],
            'Other Loan' => ['otherLoan', 1],
            'Pay-Day Loan' => ['payDayLoan', 1],
            'Unsecured Personal Loan' => ['unsecuredPersonalLoan', 1],
            'Car Loan' => ['carLoan', 1],
            'Other Asset Loan' => ['otherAssetLoan', 1],
            'Novated Lease' => ['novatedLease', 1],
            'HECS-HELP' => ['HECSHELP', 1],
            'Other Liability' => ['otherLiability', 1],
            'Outstanding Taxation' => ['outstandingTaxation', 1],
            'Mortgage - Investment' => ['mortgageInvestment', 0],
            'Credit Card' => ['creditCard', 0],
        ];
    }
}
