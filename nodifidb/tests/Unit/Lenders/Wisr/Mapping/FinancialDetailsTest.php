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
use App\Models\Application\Income as ApplicationIncome;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class FinancialDetailsTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_taxable_income_details()
    {
        $this->traveler->getApplication()->getPrimaryPerson()->incomes()->save(
            factory(ApplicationIncome::class)->state('secondary-age-pension')->make([
                'gross_annual_income' => 123456.0,
            ])
        );

        $this->assertMatchesJsonSnapshot(
            TaxableIncome::fromModel($this->traveler->getApplication()->getPrimaryPerson())->toArray()
        );
    }

    /** @test */
    public function it_handles_non_taxable_income_details()
    {
        $this->assertMatchesJsonSnapshot(
            NonTaxableIncome::fromModel($this->traveler->getApplication()->getPrimaryPerson())->toArray()
        );
    }

    /** @test */
    public function it_handles_credit_card_details()
    {
        $this->assertMatchesJsonSnapshot(
            CreditCard::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->liabilities->first->isCreditCard(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_asset_details()
    {
        $this->assertMatchesJsonSnapshot(
            AssetDetails::fromModel($this->traveler->getApplication()->getPrimaryPerson())->toArray()
        );
    }

    /** @test */
    public function it_handles_living_expenses_monthly_details()
    {
        $this->assertMatchesJsonSnapshot(
            LivingExpensesMonthly::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->expenses->first->isLivingExpenses(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_personal_loans_details()
    {
        $this->assertMatchesJsonSnapshot(
            PersonalLoan::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->liabilities->reject->isCreditCard()->first(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_rent_details()
    {
        $this->assertMatchesJsonSnapshot(
            Rent::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->expenses->first->isRental(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_other_income_details()
    {
        $this->assertMatchesJsonSnapshot(
            OtherIncome::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isSecondary(),
            )->toArray()
        );
    }
}
