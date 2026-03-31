<?php

declare(strict_types=1);

namespace Database\Seeders\Tests\Applications;

use App\ApplicationForms\CreditPapers\Actions\SyncReportData;
use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\BusinessActivityStatements\Data\FiscalQuarter;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecards\Data\BalanceSheet;
use App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustment;
use App\Calculators\FinancialScorecards\Data\Lending;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\CashFlowChart;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\FundingAndServicingChart;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Calculators\FinancialScorecards\Enums\ProfitabilityChart;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Acquisition;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Development;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\DevelopmentCosts;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\IndividualCost;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input as DataInput;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\PropertyData;
use App\Calculators\StatementsOfPosition\Data\AssetLiability;
use App\Calculators\StatementsOfPosition\Data\AssetLiabilityValue;
use App\Calculators\StatementsOfPosition\Data\Input;
use App\Data\CreditPapers;
use App\Enums\CommercialLending\AnzsicCode;
use App\Enums\CommercialLending\ConductRating;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Enums\CommercialLending\Product;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialEnquiry;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CommercialScenarioSecurity;
use App\Models\Application\CreditPaper;
use App\Models\Application\FinancialAnalysis;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Spatie\LaravelData\DataCollection;

class CommercialLendingSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create();

        $application = Application::factory()->create([
            'owner_user_id' => $user->id,
            'type' => ApplicationType::commercialLending()->value,
        ]);

        // Loan.
        $application->loan()->save(
            Loan::factory()->create([
                'kind_id' => Kinds\Loan::company()->value,
                'loan_type' => LoanType::unknown()->value,
                'finance_for_business_purposes' => YesNo::Yes->value,
            ])
        );

        // Enquiry.
        $application->commercialEnquiry()->save(
            CommercialEnquiry::factory()->make([
                'initial_requirements' => '<p>Additional Scaffolding specific EF of $2.5m to support proposed capex on scaffolding</p><p>Additional EF limit of $1m for other equipment, including trucks, forklifts etc.</p>',
                'customer_background' => '<p>Gary Smith is the founder and Director of Smith Scaffolding. The business was founded in 2013 and has progressively been building into a successful supplier of scaffolding to the high rise residential/commercial sector in the construction industry in QLD.</p><p>ANZ have been the main bank since 2017. The client is about to embark on the next growth phase of the business and hence, is looking to explore finance options that will provide a platform to partner and achieve the goals that are being considered.</p>',
                'business_strategy' => '<p>Continue to build out the scaffolding business in 3 parts:</p><ul><li>Dry Hire</li><li>Scaffolding Hire with consulting</li><li>Full service scaffolding hire & erection services</li></ul><p>Client\'s cash flow details the growth of each of these divisions in 2024 FY and the forecasted performance of each through to June 2024.</p><p>There are short term capex requirements regarding scaffolding funding and in the short to medium term, the business needs a new premises to operate from given the amount of scaffolding currently owned. Note that the current property at Fake Street is 3,800sqm with a shed of approximately 1,000sqm. Gary is currently looking at new sites (vacant land) of up to 20,000sqm. Initially, he will look to create hard stand and shed storage on the new site and eventually, build the new corporate office for ultimate relocation to the new premises.</p>',
                'management_experience' => '<p>Gary Smith has been in the scaffolding industry for 20 years and has built a successful business in the last 8 years. He has a strong team of 57 employees and has a strong reputation in the industry. The business has a strong pipeline of work and is looking to expand into new markets.</p>',
                'number_of_employees' => 57,
                'tenure_with_primary_bank' => 7,
                'other_bank' => 'ANZ',
                'financial_conduct' => ConductRating::Good,
                'ato_conduct' => ConductRating::Good,
            ])
        );

        // Key Contact.
        $keyContactAddress = $application->addresses()->save(
            Address::factory()->create([
                'street_number' => '123',
                'street_name' => 'Fake',
                'street_type' => 'Street',
                'suburb' => 'Brisbane',
                'postcode' => '4000',
                'country' => 'Australia',
            ])
        );

        $keyContactOccupancy = $application->occupancies()->save(
            Occupancy::factory()
                ->for($keyContactAddress)
                ->current()
                ->create()
        );

        $keyContact = $application->people()->save(
            Person::factory()
                ->create([
                    'first_name' => 'Gary',
                    'middle_name' => '',
                    'last_name' => 'Smith',
                    'mobile_phone' => '0400000000',
                    'email' => 'gary.smith@smithscaffolding.com',
                    'commercial_role' => 'Director',
                ])
        );

        $keyContact->occupancies()->save($keyContactOccupancy);

        AddApplicationPart::make($application)
            ->add($keyContact)
            ->toLoan()
            ->as(Kinds\Part::keyContact())
            ->save();

        // Key Contact 2.
        $keyContact2 = $application->people()->save(
            Person::factory()
                ->create([
                    'first_name' => 'Jenny',
                    'middle_name' => '',
                    'last_name' => 'Smith',
                    'mobile_phone' => '0400000000',
                    'email' => 'jenny.smith@smithscaffolding.com',
                    'commercial_role' => 'Director',
                ])
        );

        AddApplicationPart::make($application)
            ->add($keyContact2)
            ->toLoan()
            ->as(Kinds\Part::keyContact())
            ->save();

        // Primary Borrower.
        $primaryBorrower = $application->businesses()->save(
            Business::factory()
                ->create([
                    'kind_id' => Kinds\Business::company()->value,
                    'business_legal_name' => 'Smith Scaffolding',
                    'abn_number' => '17 186 936 926',
                    'acn_number' => null,
                    'registered_business_name' => 'Smith Scaffolding Pty Ltd',
                    'website' => 'http://smithscaffolding.com',
                    'notes' => '<p>Provision of scaffolding to the construction industry.</p>',
                    'anzsic_code' => AnzsicCode::Code6631,
                    'date_registered_abn' => '2010-06-30',
                    'date_registered_gst' => '2010-06-30',
                ])
        );

        $primaryBorrowerAddress = $application->addresses()->save(
            Address::factory()->create([
                'street_number' => '123',
                'street_name' => 'Fake',
                'street_type' => 'Street',
                'suburb' => 'Brisbane',
                'postcode' => '4000',
                'country' => 'Australia',
            ])
        );

        $primaryBorrowerAddress->businesses()->save($primaryBorrower);

        AddApplicationPart::make($application)
            ->add($primaryBorrower)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        // Primary Structure.
        AddApplicationPart::make($application)
            ->add($keyContact)
            ->to($primaryBorrower)
            ->as(Kinds\Part::director())
            ->save();

        AddApplicationPart::make($application)
            ->add($keyContact)
            ->to($primaryBorrower)
            ->as(Kinds\Part::beneficialOwner())
            ->save();

        AddApplicationPart::make($application)
            ->add($keyContact2)
            ->to($primaryBorrower)
            ->as(Kinds\Part::beneficialOwner())
            ->save();

        // SPV1.
        $spv1 = $application->businesses()->save(
            Business::factory()
                ->create([
                    'kind_id' => Kinds\Business::company()->value,
                    'business_legal_name' => 'Smith Scaffolding HR',
                    'abn_number' => '17 639 986 016',
                    'acn_number' => null,
                    'registered_business_name' => 'Smith Scaffolding HR Pty Ltd',
                    'website' => 'http://smithscaffolding.com',
                    'notes' => '<p>Human Resource company supporting the Scaffolding business.</p>',
                    'anzsic_code' => AnzsicCode::Code7211,
                    'date_registered_abn' => '2010-06-30',
                    'date_registered_gst' => '2010-06-30',
                ])
        );

        AddApplicationPart::make($application)
            ->add($spv1)
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        AddApplicationPart::make($application)
            ->add($keyContact)
            ->to($spv1)
            ->as(Kinds\Part::director())
            ->save();

        AddApplicationPart::make($application)
            ->add($keyContact2)
            ->to($spv1)
            ->as(Kinds\Part::beneficialOwner())
            ->save();

        // SPV2.
        $spv2 = $application->businesses()->save(
            Business::factory()
                ->create([
                    'kind_id' => Kinds\Business::company()->value,
                    'business_legal_name' => 'Smith Backup Scaffolding',
                    'abn_number' => '17 011 043 729',
                    'acn_number' => null,
                    'registered_business_name' => 'Smith Backup Scaffolding Pty Ltd',
                    'website' => 'http://smithscaffolding.com',
                    'notes' => '<p>Asset owning entity for the group.</p>',
                    'anzsic_code' => AnzsicCode::Code6631,
                    'date_registered_abn' => '2010-06-30',
                    'date_registered_gst' => '2010-06-30',
                ])
        );

        AddApplicationPart::make($application)
            ->add($spv2)
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        AddApplicationPart::make($application)
            ->add($keyContact2)
            ->to($spv2)
            ->as(Kinds\Part::director())
            ->save();

        AddApplicationPart::make($application)
            ->add($keyContact2)
            ->to($spv2)
            ->as(Kinds\Part::beneficialOwner())
            ->save();

        // SPV3.
        $spv3 = $application->businesses()->save(
            Business::factory()
                ->create([
                    'kind_id' => Kinds\Business::company()->value,
                    'business_legal_name' => 'Smith & Smith Scaffolding',
                    'abn_number' => '17 583 486 840',
                    'acn_number' => null,
                    'registered_business_name' => 'Smith & Smith Scaffolding Pty Ltd',
                    'website' => 'http://smithscaffolding.com',
                    'notes' => '<p>Parent company.</p>',
                    'anzsic_code' => AnzsicCode::Code6631,
                    'date_registered_abn' => '2010-06-30',
                    'date_registered_gst' => '2010-06-30',
                ])
        );

        AddApplicationPart::make($application)
            ->add($spv3)
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        $spv3Director2 = $application->people()->save(
            Person::factory()->create([
                'first_name' => 'Barry',
                'middle_name' => '',
                'last_name' => 'Smith',
                'mobile_phone' => '0400000000',
                'email' => 'barry.smith@smithscaffolding.com',
                'commercial_role' => 'Director',
            ])
        );

        $spv3Director3 = $application->people()->save(
            Person::factory()->create([
                'first_name' => 'George',
                'middle_name' => '',
                'last_name' => 'Smith',
                'mobile_phone' => '0400000000',
                'email' => 'george.smith@smithscaffolding.com',
                'commercial_role' => 'Director',
            ])
        );

        AddApplicationPart::make($application)
            ->add($keyContact)
            ->to($spv3)
            ->as(Kinds\Part::director())
            ->save();

        AddApplicationPart::make($application)
            ->add($keyContact)
            ->to($spv3)
            ->as(Kinds\Part::beneficialOwner())
            ->save();

        AddApplicationPart::make($application)
            ->add($spv3Director2)
            ->to($spv3)
            ->as(Kinds\Part::director())
            ->save();

        AddApplicationPart::make($application)
            ->add($spv3Director2)
            ->to($spv3)
            ->as(Kinds\Part::beneficialOwner())
            ->save();

        AddApplicationPart::make($application)
            ->add($spv3Director3)
            ->to($spv3)
            ->as(Kinds\Part::director())
            ->save();

        AddApplicationPart::make($application)
            ->add($spv3Director3)
            ->to($spv3)
            ->as(Kinds\Part::beneficialOwner())
            ->save();

        // Scorecard for Primary Borrower.
        $primaryBorrowerFinancialScorecard = $application->calculators()->save(Calculator::factory()->make([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
            'input' => new Scorecard(
                businessName: 'Smith Scaffolding Pty Ltd',
                businessId: $primaryBorrower->id,
                numberOfPeriods: '4',
                description: 'description',
                toYear: '2024',
                periodType: PeriodType::Financial,
                collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
                collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
                periods: Period::collect([
                    new Period(
                        year: '2020',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(8_562_031),
                        costOfGoodsSold: Money::make(8_144_361),
                        netProfitBeforeTax: Money::make(-340_874),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(22_305),
                        depreciationAmount: Money::make(1_286),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(627),
                            accountsReceivable: Money::make(948_389),
                            inventory: Money::make(0),
                            fixedAssets: Money::make(22_384),
                            totalAssets: Money::make(2_807_600),
                            totalCurrentAssets: Money::make(1_001_368),
                            accountsPayable: Money::make(1_577_133),
                            totalLiabilities: Money::make(2_793_216),
                            totalCurrentLiabilities: Money::make(1_880_921),
                        ),
                        lending: new Lending(
                            currentLoans: Money::make(303_851),
                            nonCurrentLoans: Money::make(201_517),
                        )
                    ),
                    new Period(
                        year: '2021',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(9_619_558),
                        costOfGoodsSold: Money::make(8_732_207),
                        netProfitBeforeTax: Money::make(-142_904),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(37_410),
                        depreciationAmount: Money::make(26_462),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(15_000),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(729),
                            accountsReceivable: Money::make(1_124_944),
                            inventory: Money::make(0),
                            fixedAssets: Money::make(362_249),
                            totalAssets: Money::make(3_720_845),
                            totalCurrentAssets: Money::make(1_272_806),
                            accountsPayable: Money::make(2_208_911),
                            totalLiabilities: Money::make(3_714_264),
                            totalCurrentLiabilities: Money::make(2_794_844),
                        ),
                        lending: new Lending(
                            currentLoans: Money::make(585_933),
                            nonCurrentLoans: Money::make(339_846),
                        )
                    ),
                    new Period(
                        year: '2022',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(9_593_166),
                        costOfGoodsSold: Money::make(10_198_242),
                        netProfitBeforeTax: Money::make(-1_413_455),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(49_975),
                        depreciationAmount: Money::make(26_287),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(0),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(729),
                            accountsReceivable: Money::make(1_412_971),
                            inventory: Money::make(0),
                            fixedAssets: Money::make(185_962),
                            totalAssets: Money::make(2_195_982),
                            totalCurrentAssets: Money::make(1_858_121),
                            accountsPayable: Money::make(1_927_564),
                            totalLiabilities: Money::make(3_602_856),
                            totalCurrentLiabilities: Money::make(2_494_487),
                        ),
                        lending: new Lending(
                            currentLoans: Money::make(20_071),
                            nonCurrentLoans: Money::make(0),
                        )
                    ),
                    new Period(
                        year: '2023',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(13_422_299),
                        costOfGoodsSold: Money::make(10_467_335),
                        netProfitBeforeTax: Money::make(1_787_558),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(66_157),
                        depreciationAmount: Money::make(47_773),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(318_000),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(161),
                            accountsReceivable: Money::make(1_702_475),
                            inventory: Money::make(0),
                            fixedAssets: Money::make(301_594),
                            totalAssets: Money::make(3_797_210),
                            totalCurrentAssets: Money::make(3_494_949),
                            accountsPayable: Money::make(1_927_564),
                            totalLiabilities: Money::make(3_733_949),
                            totalCurrentLiabilities: Money::make(2_540_985),
                        ),
                        lending: new Lending(
                            currentLoans: Money::make(17_738),
                            nonCurrentLoans: Money::make(0),
                        )
                    ),
                ], DataCollection::class),
            ),
        ]));

        $primaryBorrowerFinancialScorecard->businesses()->save($primaryBorrower);

        $primaryBorrowerFinancialScorecard->analysis()->save(new FinancialAnalysis([
            'profitability_charts' => [
                ProfitabilityChart::Ebitda,
                ProfitabilityChart::ReturnOnTotalEquity,
                ProfitabilityChart::NetProfitMarginPercentage,
                ProfitabilityChart::GrossProfitMarginPercentage,
                ProfitabilityChart::RevenueGrowthPercentage,
                ProfitabilityChart::ReturnOnTotalAssetsPercentage,
            ],
            'profitability_comments' => '<p>Profitability has increased damatically in the last financial year, allowing for an increase in lending serviceability.</p>',
            'cash_flow_charts' => [
                CashFlowChart::PayablesDays,
                CashFlowChart::InventoryDays,
                CashFlowChart::ReceivableDays,
                CashFlowChart::WorkingCapitalDays,
            ],
            'cash_flow_comments' => '<p>As mentioned, increase in business has created an increase in cash flow.</p></p>',
            'funding_and_servicing_charts' => [
                FundingAndServicingChart::DebtToAssets,
                FundingAndServicingChart::DebtToEquity,
                FundingAndServicingChart::DebtToEbitda,
                FundingAndServicingChart::InterestCover,
            ],
            'funding_and_servicing_comments' => '<p>Smith Scaffolding has potential for increased funding based on growth in the last financial year.</p>',
            'business_value' => '<p>Smith Scaffolding, along with associated business entities, show a trending increase in value.</p>',
            'industry_analysis' => '<p>An increase in business post-COVID that appears to be a continuing trend.</p>',
            'observations' => '<p>None of issue.</p>',
        ]));

        // Scorecard for Spv1.
        $spv1FinancialScorecard = $application->calculators()->save(Calculator::factory()->make([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
            'input' => new Scorecard(
                businessName: 'Smith Scaffolding Pty Ltd HR',
                businessId: $spv1->id,
                numberOfPeriods: '4',
                description: 'description',
                toYear: '2024',
                periodType: PeriodType::Financial,
                collectedIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
                collectedOtherIncomeExpenseAdjustments: CollectedIncomeExpenseAdjustment::collect([], DataCollection::class),
                periods: Period::collect([
                    new Period(
                        year: '2020',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(5_928_388),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(44_261),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(7_227),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(75_000),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(7_965),
                            accountsReceivable: Money::make(1_453_912),
                            inventory: Money::make(0),
                            fixedAssets: Money::make(0),
                            totalAssets: Money::make(1_823_857),
                            totalCurrentAssets: Money::make(1_461_878),
                            accountsPayable: Money::make(0),
                            totalLiabilities: Money::make(1_024_222),
                            totalCurrentLiabilities: Money::make(949_222),
                        ),
                        lending: new Lending(
                            currentLoans: Money::make(0),
                            nonCurrentLoans: Money::make(0),
                        )
                    ),
                    new Period(
                        year: '2021',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(5_956_013),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(9_886),
                        taxPaid: Money::make(0),
                        interestPaid: Money::make(58_045),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(285_000),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(4_781),
                            accountsReceivable: Money::make(2_132_028),
                            inventory: Money::make(0),
                            fixedAssets: Money::make(0),
                            totalAssets: Money::make(2_367_584),
                            totalCurrentAssets: Money::make(3_136_808),
                            accountsPayable: Money::make(0),
                            totalLiabilities: Money::make(1_843_064),
                            totalCurrentLiabilities: Money::make(1_483_064),
                        ),
                        lending: new Lending(
                            currentLoans: Money::make(0),
                            nonCurrentLoans: Money::make(0),
                        )
                    ),
                    new Period(
                        year: '2022',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(6_106_856),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(170_226),
                        taxPaid: Money::make(33_087),
                        interestPaid: Money::make(83_535),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(365_000),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(8_197),
                            accountsReceivable: Money::make(1_846_570),
                            inventory: Money::make(0),
                            fixedAssets: Money::make(0),
                            totalAssets: Money::make(1_930_823),
                            totalCurrentAssets: Money::make(1_930_823),
                            accountsPayable: Money::make(0),
                            totalLiabilities: Money::make(1_634_164),
                            totalCurrentLiabilities: Money::make(1_634_164),
                        ),
                        lending: new Lending(
                            currentLoans: Money::make(0),
                            nonCurrentLoans: Money::make(0),
                        )
                    ),
                    new Period(
                        year: '2023',
                        dataType: DataType::Finalised,
                        numberOfMonths: '12',
                        operatingRevenue: Money::make(6_783_139),
                        costOfGoodsSold: Money::make(0),
                        netProfitBeforeTax: Money::make(118_613),
                        taxPaid: Money::make(34_908),
                        interestPaid: Money::make(80_126),
                        depreciationAmount: Money::make(0),
                        ownersSalaryAdjustments: Money::make(0),
                        dividends: Money::make(256_000),
                        balanceSheet: new BalanceSheet(
                            numberOfMonths: '12',
                            cash: Money::make(2_987),
                            accountsReceivable: Money::make(1_627_023),
                            inventory: Money::make(0),
                            fixedAssets: Money::make(0),
                            totalAssets: Money::make(1_686_924),
                            totalCurrentAssets: Money::make(1_295_823),
                            accountsPayable: Money::make(0),
                            totalLiabilities: Money::make(1_562_560),
                            totalCurrentLiabilities: Money::make(1_295_823),
                        ),
                        lending: new Lending(
                            currentLoans: Money::make(0),
                            nonCurrentLoans: Money::make(0),
                        )
                    ),
                ], DataCollection::class),
            ),
        ]));

        $spv1FinancialScorecard->businesses()->save($spv1);

        // Statement of Position for key contact.
        $keyContactStatementOfPosition = $application->calculators()->save(Calculator::factory()->make([
            'application_id' => $application->id,
            'type' => CalculatorType::StatementOfPosition,
            'input' => new Input(
                description: "Gary Smith's assets and liabilities.",
                cash: AssetLiability::collect([
                    [
                        'asset' => new AssetLiabilityValue(
                            description: 'Gary keeps "rainy day" savings.',
                            amount: Money::make(103_121),
                        ),
                        'liability' => new AssetLiabilityValue(
                            amount: null,
                            description: null
                        ),
                    ],
                ], DataCollection::class),
                property: AssetLiability::collect([
                    [
                        'asset' => new AssetLiabilityValue(
                            description: 'Owner occupied home.',
                            amount: Money::make(878_000),
                        ),
                        'liability' => new AssetLiabilityValue(
                            amount: Money::make(438_000),
                            description: 'Owner occupied home.'
                        ),
                    ],
                    [
                        'asset' => new AssetLiabilityValue(
                            description: 'Special Dungeon',
                            amount: Money::make(378_000),
                        ),
                        'liability' => new AssetLiabilityValue(
                            amount: null,
                            description: null
                        ),
                    ],
                ], DataCollection::class),
                business: AssetLiability::collect([
                    [
                        'asset' => new AssetLiabilityValue(
                            description: 'Stock on Hand',
                            amount: Money::make(478_000),
                        ),
                        'liability' => new AssetLiabilityValue(
                            amount: Money::make(238_000),
                            description: 'Stock Holding Cost'
                        ),
                    ],
                    [
                        'asset' => new AssetLiabilityValue(
                            description: null,
                            amount: null,
                        ),
                        'liability' => new AssetLiabilityValue(
                            amount: Money::make(128_000),
                            description: 'Annual Business Rent/Expenses'
                        ),
                    ],
                ], DataCollection::class),
                investment: AssetLiability::collect([
                    [
                        'asset' => new AssetLiabilityValue(
                            description: 'DogeCoin',
                            amount: Money::make(178_000),
                        ),
                        'liability' => new AssetLiabilityValue(
                            amount: Money::make(338_000),
                            description: 'Cost of DogeCoin'
                        ),
                    ],
                ], DataCollection::class),
                vehicle: AssetLiability::collect([
                    [
                        'asset' => new AssetLiabilityValue(
                            description: 'Racing Car (Bed)',
                            amount: Money::make(28_000),
                        ),
                        'liability' => new AssetLiabilityValue(
                            amount: Money::make(18_000),
                            description: 'Racing Car (Bed) Loan'
                        ),
                    ],
                    [
                        'asset' => new AssetLiabilityValue(
                            description: 'Seedy Van',
                            amount: Money::make(28_000),
                        ),
                        'liability' => new AssetLiabilityValue(
                            amount: null,
                            description: null
                        ),
                    ],
                ], DataCollection::class),
                other: AssetLiability::collect([
                    [
                        'asset' => new AssetLiabilityValue(
                            description: null,
                            amount: null,
                        ),
                        'liability' => new AssetLiabilityValue(
                            amount: Money::make(49_500),
                            description: 'Personal Development Loan'
                        ),
                    ],
                ], DataCollection::class),
            ),
        ]));

        $keyContactStatementOfPosition->people()->save($keyContact);

        // Feasibility Scenario for proposed loan.
        $primaryBorrowerCommercialScenario = $application->commercialScenarios()->save(
            CommercialScenario::factory()
                ->make([
                    'name' => 'Proposed Financial Structure',
                    'description' => '<p>Cash flow projection has been provided by the client showing performance to June 2024 and respective financial performance and measures.</p>',
                    'security_comments' => '<p>Smith Scaffolding has a number of securities attached to existing loans.</p>',
                    'proposed_credit_conditions' => '<p>No conditions mentioned</p>',
                    'proposed_pricing' => '<p>A broker fee may be attached to the approval of the proposed loan.</p>',
                    'recommendations' => '<p>This proposed scenario should be actioned three or less months from the date of this document in order for it to remain relevant</p>',
                    'debt_servicing_method' => DebtServicingMethod::SelectBusinesses,
                ])
        );

        $primaryBorrowerCommercialScenario->businesses()->saveMany([
            $primaryBorrower,
            $spv2,
        ]);

        // Scenario Entity for primary borrower.
        $primaryBorrowerCommercialScenario->commercialScenarioEntities()->save(
            $primaryBorrowerEntity = CommercialScenarioEntity::factory()->for($primaryBorrower)->make()
        );
        $primaryBorrowerCommercialScenario->commercialScenarioSecurities()->saveMany([
            CommercialScenarioSecurity::factory()->make([
                'key' => 'S1',
                'description' => 'GSI over Smith Scaffolding Pty Ltd',
            ]),
            CommercialScenarioSecurity::factory()->make([
                'key' => 'S2',
                'description' => 'Directors Guarantee from Gary Smith',
            ]),
            CommercialScenarioSecurity::factory()->make([
                'key' => 'S3',
                'description' => 'Corporate Guarantee from Smith Scaffolding HR Pty Ltd & Smith Scafforlding Pty Ltd secured by respective GSI(s) for both',
            ]),
        ]);
        $primaryBorrowerFacility = $primaryBorrowerEntity->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
            'key' => 'F1',
            'existing_product' => Product::Overdraft,
            'existing_lender' => 'ANZ',
            'use_of_funds' => '',
        ]));
        $primaryBorrowerFacility->commercialScenarioSecurities()->sync(
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(0)->id,
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(1)->id,
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(2)->id,
        );

        $primaryBorrowerEntity->commercialScenario
            ?->commercialScenarioSecurities
            ->each(fn ($security) => $security->businesses()->sync([$primaryBorrowerEntity->business_id]));

        // Scenario Entity for Spv2
        $primaryBorrowerCommercialScenario->commercialScenarioEntities()->save(
            $spvEntity = CommercialScenarioEntity::factory()->for($spv2)->make()
        );
        $primaryBorrowerCommercialScenario->commercialScenarioSecurities()->saveMany([
            CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $spvEntity->commercial_scenario_id,
                'key' => 'S1',
                'description' => 'PPSR charges over the asset(s) financed',
            ]),
            CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $spvEntity->commercial_scenario_id,
                'key' => 'S2',
                'description' => 'Directors Guarantee from Gary Smith',
            ]),
            CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $spvEntity->commercial_scenario_id,
                'key' => 'S3',
                'description' => 'Corporate Guarantee from Smith Scaffolding HR Pty Ltd & Smith Scafforlding Pty Ltd secured by respective GSI(s) for both',
            ]),
            CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $spvEntity->commercial_scenario_id,
                'key' => 'S4',
                'description' => 'Corporate Guarantee from G & J Smith Pty Ltd secured by the property situated at Fake Street.',
            ]),
        ]);
        $primaryBorrowerCommercialScenario->refresh()->commercialScenarioSecurities->get(3)->businesses()->sync($spvEntity->business_id);
        $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(4)->businesses()->sync($spvEntity->business_id);
        $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(5)->businesses()->sync($spvEntity->business_id);
        $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(6)->businesses()->sync($spvEntity->business_id);
        $spvFacility1 = $spvEntity->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
            'key' => 'F1',
            'existing_product' => Product::AssetFinance,
            'existing_lender' => 'ANZ',
            'use_of_funds' => '',
        ]));
        $spvFacility1->commercialScenarioSecurities()->sync([
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(3)->id,
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(4)->id,
        ]);
        $spvFacility2 = $spvEntity->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
            'key' => 'F2',
            'existing_product' => Product::AssetFinance,
            'existing_lender' => 'Various Lenders',
            'use_of_funds' => '',
        ]));
        $spvFacility2->commercialScenarioSecurities()->sync([
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(3)->id,
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(4)->id,
        ]);
        $spvFacility3 = $spvEntity->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
            'key' => 'F3',
            'existing_product' => Product::AssetFinanceMasterLimit,
            'existing_lender' => 'TBC',
            'use_of_funds' => '',
        ]));
        $spvFacility3->commercialScenarioSecurities()->sync([
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(3)->id,
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(4)->id,
        ]);
        $spvFacility4 = $spvEntity->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
            'key' => 'F4',
            'existing_product' => Product::CommercialTermLoan,
            'existing_lender' => 'ANZ',
            'use_of_funds' => '',
        ]));
        $spvFacility4->commercialScenarioSecurities()->sync([
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(3)->id,
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(4)->id,
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(5)->id,
        ]);
        $spvFacility5 = $spvEntity->commercialScenarioFacilities()->save(CommercialScenarioFacility::make([
            'key' => 'F5',
            'existing_product' => Product::CommercialTermLoan,
            'existing_lender' => 'ANZ',
            'use_of_funds' => '',
        ]));
        $spvFacility5->commercialScenarioSecurities()->sync([
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(3)->id,
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(4)->id,
            $primaryBorrowerCommercialScenario->commercialScenarioSecurities->get(5)->id,
        ]);

        // A business Activity Statement.
        $primaryBorrower->calculators()->save(Calculator::factory()->create([
            'type' => CalculatorType::BusinessActivityStatement,
            'application_id' => $application->id,
            'input' => new BasCalculatorInput(
                name: 'Business Activity Statement for Smith Scaffolding.',
                description: 'Outlines the previous two fiscal quarters.',
                fiscalQuarters: FiscalQuarter::collect([
                    new FiscalQuarter(
                        endDate: CarbonImmutable::parse('2023-06-30'),
                        totalSalesExGst: Money::make(1_204_230),
                        gstOnSales: Money::make(193_492),
                        totalPurchasesExGst: Money::make(134_946),
                        gstOnPurchases: Money::make(12_467),
                        adjustments: Money::make(1_735),
                        salariesAndWages: Money::make(251_729),
                    ),
                    new FiscalQuarter(
                        endDate: CarbonImmutable::parse('2023-03-31'),
                        totalSalesExGst: Money::make(1_000_893),
                        gstOnSales: Money::make(344_467),
                        totalPurchasesExGst: Money::make(134_356),
                        gstOnPurchases: Money::make(12_749),
                        adjustments: Money::make(1_639),
                        salariesAndWages: Money::make(252_352),
                    ),
                ], DataCollection::class)
            ),
        ]));

        // A property development funding worksheet
        $fixedCost = new IndividualCost(
            totalCost: Money::make(100000),
            contributions: Money::make(25000),
        );
        $primaryBorrower->calculators()->save(Calculator::factory()->create([
            'type' => CalculatorType::PropertyDevelopmentFundingWorksheet,
            'application_id' => $application->id,
            'input' => new DataInput(
                calculatorName: 'Property Worksheet',
                address: '123 Fake Street',
                description: 'A summary of Smith Scaffolding property investments.',
                sellingPercentage: 13,
                totalPresales: Money::make(50000),
                properties: PropertyData::collect([
                    new PropertyData(
                        index: 0,
                        typeOfProperty: 'Apartment',
                        units: '3',
                        unitValue: Money::make(200000)
                    ),
                    new PropertyData(
                        index: 3,
                        typeOfProperty: 'House',
                        units: '1',
                        unitValue: Money::make(1000000)
                    ),
                ], DataCollection::class),
                developmentCosts: new DevelopmentCosts(
                    acquisition: new Acquisition(
                        landValuation: $fixedCost,
                        acquisitionCosts: $fixedCost,
                        approvalCosts: $fixedCost,
                        otherCosts: $fixedCost,
                    ),
                    development: new Development(
                        constructionCosts: $fixedCost,
                        contingency: $fixedCost,
                        councilFees: $fixedCost,
                        statutoryCosts: $fixedCost,
                        consultants: $fixedCost,
                        strataCosts: $fixedCost,
                        managementFees: $fixedCost,
                        marketing: $fixedCost,
                        sellingCosts: $fixedCost,
                        financingCosts: $fixedCost,
                        openSpaceFees: $fixedCost,
                    ),
                    gst: $fixedCost,
                    capitalisedInterest: $fixedCost,
                )
            ),
        ]));

        // Scorecard for consolidated group.
        $consolidatedGroupScorecard = $application->calculators()->save(Calculator::factory()->make([
            'application_id' => $application->id,
            'type' => CalculatorType::FinancialScorecard,
            'input' => Scorecard::blank()
                ->aggregate($primaryBorrowerFinancialScorecard->input)
                ->aggregate($spv1FinancialScorecard->input),
        ]));

        $consolidatedGroupScorecard->analysis()->save(new FinancialAnalysis([
            'profitability_charts' => [
                ProfitabilityChart::Ebitda,
                ProfitabilityChart::ReturnOnTotalEquity,
                ProfitabilityChart::NetProfitMarginPercentage,
                ProfitabilityChart::GrossProfitMarginPercentage,
                ProfitabilityChart::RevenueGrowthPercentage,
                ProfitabilityChart::ReturnOnTotalAssetsPercentage,
            ],
            'profitability_comments' => '<p>Profitability has increased damatically in the last financial year, allowing for an increase in lending serviceability.</p>',
            'cash_flow_charts' => [
                CashFlowChart::PayablesDays,
                CashFlowChart::InventoryDays,
                CashFlowChart::ReceivableDays,
                CashFlowChart::WorkingCapitalDays,
            ],
            'cash_flow_comments' => '<p>As mentioned, increase in business has created an increase in cash flow.</p></p>',
            'funding_and_servicing_charts' => [
                FundingAndServicingChart::DebtToAssets,
                FundingAndServicingChart::DebtToEquity,
                FundingAndServicingChart::DebtToEbitda,
                FundingAndServicingChart::InterestCover,
            ],
            'funding_and_servicing_comments' => '<p>Smith Scaffolding has potential for increased funding based on growth in the last financial year.</p>',
            'business_value' => '<p>Smith Scaffolding, along with associated business entities, show a trending increase in value.</p>',
            'industry_analysis' => '<p>An increase in business post-COVID that appears to be a continuing trend.</p>',
            'observations' => '<p>None of issue.</p>',
        ]));

        // Credit paper proposing new financing.
        $creditPaper = CreditPaper::make([
            'name' => 'Proposal for increasing overdraft facility.',
            'report_data' => new CreditPapers\CreditPaperReportData(
                introduction: new CreditPapers\TextData(
                    text: '<p>We submit the following finance application for approval of:</p><ul><li>Refinance of existing Commercial Term Loan for the property situated at 123 Fake Street Brisbane QLD</li><li>Refinance and increase in the Overdraft facility for Smith Scaffolding Pty Ltd</li><li>Refinance of the two existing business loans in the name of Smith Scaffolding Backup Pty Ltd established to purchase scaffolding</li><li>Additional $3.5m Equipment Finance funding (via a master limit is preferable) to allow for the immediate funding of circa $2m in scaffolding acquired from Other Scaffolding. The remaining available EF limit to be applied to further scaffolding or vehicle/forklift purchases as required.</li></ul><p>Refinance of the two existing business loans in the name of Smith Scaffolding Backup Pty Ltd established to purchase scaffolding</p>',
                    enabled: true,
                ),
                businessBackground: new CreditPapers\TextData(
                    text: '<p>Gary Smith is the founder and Director of Smith Scaffolding. The business was founded in 2013 and has progressively been building into a successful supplier of scaffolding to the high rise residential/commercial sector in the construction industry in QLD - http://smithscaffolding.com.au/about-us/</p><p>ANZ have been the main bank since 2017. The client is about to embark on the next growth phase of the business and hence, is looking to explore finance options that will provide a platform to partner and realise the business strategy.</p><p>The business experienced steady growth between 2013 and COVID. During COVID, major scaffolding companies and competitors were bidding for jobs during a time when everyone was concerned about whether construction would continue or be disrupted by the global COVID pandemic. To continue winning contracts and tenders, companies were dropping margins so significantly that some of the jobs one were just above breakeven to continue to secure work. Smith Scaffolding was not immune from this and participated in securing some of these jobs. The below provides an indication of the margins during this period and post COVID.</p><p>The final contracts quote during COVID are now almost complete and as per the financial performance of the business, the new contracts secured at the improved margins have resulted in substantially improved profit results in FY 23 and to Feb FY 24.</p><p>Importantly, during this challenging phase for the industry, Gary made the decision to invest heavily in the processes, systems and policies to build a foundation that could scale when the market rebounded. Included in this capability uplift were investments in:</p><ul><li>Pipeline tracking and management</li><li>Job progress and variations</li><li>Creation of dry hire and consulting contracts in addition to the traditional supply and erection services offered</li><li>The sophistication and regularity of budget and forecasting capability</li><li>Creation of a compelling employee value proposition to drive staff recruitment, retention and productivity</li><li>Development of the LinkedIn channel capability to reach all major builders in QLD and all employees of scaffolding businesses along with project managers for the major QLD builders</li></ul><p>The strategy for the business is to continue to drive profitability and efficiency through:</p><ul><li>Continued investment in scaffolding</li><li>Continued focus on scaffolding utilisation</li><li>Development of the dry hire and consulting streams of revenue</li><li>Ongoing focus on business culture to drive high performance and staff satisfaction</li><li>Secure a new site to accommodate the growing business within the next 12-18 months</li></ul>',
                    enabled: true,
                ),
                businessStrategy: new CreditPapers\TextData(
                    text: '<p>The strategy for the business is to continue to drive profitability and efficiency through:</p><ul><li>Continued investment in scaffolding</li><li>Continued focus on scaffolding utilisation</li><li>Development of the dry hire and consulting streams of revenue</li><li>Ongoing focus on business culture to drive high performance and staff satisfaction</li><li>Secure a new site to accommodate the growing business within the next 12-18 months</li></ul>',
                    enabled: true,
                ),
                managementExperience: new CreditPapers\TextData(
                    text: "<p>Gary Smith is the Business Owner and driver of the business. He commenced in the construction industry, working for his father's business and eventually took over the running of the scaffolding component of the business. From there, he decided to start his own scaffolding business and since 2013, has leveraged his knowledge and industry contacts to build the business to where it is today.</p>",
                    enabled: true,
                ),
                structure: CreditPapers\StructureData::from(),
                proposedScenario: new CreditPapers\ProposedScenarioData(
                    id: $primaryBorrowerCommercialScenario->id
                ),
                businessDetails: CreditPapers\BusinessData::collect([], DataCollection::class),
                personDetails: CreditPapers\PersonData::collect([], DataCollection::class),
                businessFeasibilities: CreditPapers\FeasibilityData::collect([], DataCollection::class),
                personFeasibilities: CreditPapers\FeasibilityData::collect([], DataCollection::class)
            ),
        ])
            ->application()->associate($application)
            ->user()->associate($user);

        $creditPaper->save();

        $application->refresh()->businesses->each(function ($business) use ($application) {
            if (! $scorecard = $business->calculators()->forApplication($application)->financialScorecards()->first()) {
                $scorecard = $business->calculators()->create([
                    'application_id' => $application->id,
                    'type' => CalculatorType::FinancialScorecard,
                    'input' => Scorecard::blank(),
                ]);
            }
            $scorecard->analysis()->firstOrCreate();
        });

        app(SyncReportData::class)->__invoke($creditPaper);
    }
}
