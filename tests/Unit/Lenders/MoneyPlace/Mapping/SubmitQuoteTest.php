<?php

namespace Tests\Unit\Lenders\MoneyPlace\Mapping;

use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitQuote;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Channel;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-MoneyPlace
 * @group Lenders-MoneyPlace-Mapping
 */
final class SubmitQuoteTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_sets_submit_quote_payload(): void
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                SubmitQuote::fromApplication($this->traveler->getApplication())->toArray(),
                ['email']
            )
        );
    }

    /** @test */
    public function it_defaults_the_channel_to_broker(): void
    {
        $submitQuote = SubmitQuote::fromApplication($this->traveler->getApplication());

        EnumAssertions::assertSameEnum(Channel::broker(), $submitQuote->channel);
    }

    /**
     * @test
     *
     * @dataProvider productProvider
     */
    public function it_correctly_sets_product(string $loanType, string $product): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => $loanType,
        ]);

        $submitQuote = SubmitQuote::fromApplication($application);

        EnumAssertions::assertSameEnum(Product::$product(), $submitQuote->product);
    }

    /** @test */
    public function it_maps_the_purpose_to_purchase_kind_when_secured_and_vehicle_condition_is_new(): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => (string) LoanType::assetFinance(),
            'personal_loan_reason' => null,
        ]);
        $application->purchases->first()->update([
            'kind_id' => (string) PurchaseKind::motorVehicle(),
            'condition' => (string) Condition::new(),
        ]);
        $submitQuote = SubmitQuote::fromApplication($application);

        EnumAssertions::assertSameEnum(Purpose::newCar(), $submitQuote->purpose);
    }

    /** @test */
    public function it_maps_the_purpose_to_personal_loan_reason_when_unsecured(): void
    {
        $application = $this->traveler->getApplication();
        $application->purchases()->delete();
        $application->loan->update([
            'loan_type' => (string) LoanType::unsecured(),
            'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
        ]);
        $submitQuote = SubmitQuote::fromApplication($application);

        EnumAssertions::assertSameEnum(Purpose::homeImprovement(), $submitQuote->purpose);
    }

    /** @test */
    public function it_correctly_computes_the_sum_of_assets_and_liabilities(): void
    {
        $application = $this->traveler->getApplication();
        $application->primaryApplicant()->assets()->delete();
        $application->primaryApplicant()->liabilities()->delete();
        $application->primaryApplicant()->assets()->save(
            Asset::factory()->personalAccount()->create([
                'asset_value' => 54321,
            ])
        );
        $application->primaryApplicant()->liabilities()->save(
            Liability::factory()->creditCard()->create([
                'amount_owing' => 10000,
            ])
        );
        $application->primaryApplicant()->liabilities()->save(
            Liability::factory()->create([
                'kind_id' => (string) LiabilityKind::unsecuredPersonalLoan(),
                'amount_owing' => 25430,
            ])
        );

        $submitQuote = SubmitQuote::fromApplication($application)->toArray();

        $this->assertSame(54321, $submitQuote['savings']);
        $this->assertSame(10000, $submitQuote['credit_card_balance']);
        $this->assertSame(25430, $submitQuote['personal_loan_balance']);
    }

    /** @test */
    public function it_sets_the_asset_details_to_null_when_unsecured(): void
    {
        $application = $this->traveler->getApplication();
        $application->purchases()->delete();
        $application->loan->update([
            'loan_type' => (string) LoanType::unsecured(),
            'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
        ]);
        $submitQuote = SubmitQuote::fromApplication($application);

        $this->assertNull($submitQuote->assetPurchaseType);
        $this->assertNull($submitQuote->assetYear);
    }

    /** @test */
    public function it_correctly_sets_the_asset_details_when_secured(): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'sale_type' => (string) SaleType::dealer(),
            'loan_type' => (string) LoanType::assetFinance(),
            'personal_loan_reason' => null,
        ]);
        $application->purchases->first()->update([
            'kind_id' => (string) PurchaseKind::motorVehicle(),
            'year_of_manufacture' => 2021,
        ]);
        $submitQuote = SubmitQuote::fromApplication($application);

        EnumAssertions::assertSameEnum(AssetPurchaseType::dealer(), $submitQuote->assetPurchaseType);
        $this->assertSame(2021, $submitQuote->assetYear);
    }

    /**
     * @test
     *
     * @dataProvider assetYearProvider
     */
    public function it_correctly_sets_asset_year_between_2000_2021(int $year, int $expected): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => (string) LoanType::assetFinance(),
            'personal_loan_reason' => null,
        ]);
        $application->purchases->first()->update([
            'year_of_manufacture' => $year,
        ]);
        $submitQuote = SubmitQuote::fromApplication($application);

        $this->assertSame($expected, $submitQuote->assetYear);
    }

    /** @test */
    public function it_correctly_computes_the_net_annual_income(): void
    {
        $application = $this->traveler->getApplication();
        $application->primaryApplicant()->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'net_monthly_amount' => 12345.0,
            ])
        )->application()->associate($application)->save();

        $submitQuote = SubmitQuote::fromApplication($application)->toArray();

        $this->assertSame(148140, $submitQuote['net_annual_income']);
    }

    /** @test */
    public function it_correctly_sets_the_employment_details_for_payg_employment(): void
    {
        $application = $this->traveler->getApplication();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'employment_job_status' => 'Full-Time',
                'net_monthly_amount' => '43000',
                'start_date' => '2016-08-01',
            ])
        );

        $submitApp = SubmitQuote::fromApplication($application)->toArray();

        $this->assertSame('full time', $submitApp['employment']);
        $this->assertSame(516000, $submitApp['net_annual_income']);
        $this->assertSame(82, $submitApp['employment_months']);
    }

    /** @test */
    public function it_correctly_sets_the_employment_details_for_self_employed(): void
    {
        $application = $this->traveler->getApplication();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentSelfEmployed()->create([
                'business_name' => 'Self Employed Business',
                'employment_job_status' => 'Self-Employed - Sole-Trader',
                'net_monthly_amount' => '43000',
                'start_date' => '2016-08-01',
                'end_date' => null,
            ])
        );

        $submitApp = SubmitQuote::fromApplication($application)->toArray();

        $this->assertSame('self employed', $submitApp['employment']);
        $this->assertSame(516000, $submitApp['net_annual_income']);
        $this->assertSame(82, $submitApp['employment_months']);
    }

    public function productProvider(): array
    {
        return [
            'Secured' => ['Asset Finance', 'secured'],
            'Unsecured' => ['Unsecured', 'unsecured'],
        ];
    }

    public function assetYearProvider(): array
    {
        return [
            '1996' => [1996, 2000],
            '2000' => [2000, 2000],
            '2015' => [2015, 2015],
            '2023' => [2023, 2021],
        ];
    }
}
