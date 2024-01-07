<?php

namespace Tests\Feature\LenderIntegrations\Traits;

use App\Http\Helpers\LenderHelpers;
use App\Lenders\Integrations\MoneyPlace\Enum\CreditCardPayment;
use App\Lenders\Integrations\NowFinance\AccessSeeker;
use App\Lenders\Integrations\NowFinance\Enum\AdditionalLoanPurpose;
use App\Lenders\Integrations\NowFinance\NowFinance;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Liability as NodifiLiability;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Money\Money;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Services
 * @group Lenders
 * @group Lenders-NowFinance
 */
class NowFinanceTest extends TenantedTestCase
{
    use NowFinance,
        MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider monthlyFrequencyValueProvider
     */
    public function it_can_get_income_per_tax_correctly(string $frequency, float $netMonthlyIncome, float $expected): void
    {
        $this->assertEquals($expected, $this->getIncomeAfterTax($netMonthlyIncome, $frequency));
    }

    /** @test */
    public function it_uses_business_name_as_employer_name_if_self_employed()
    {
        $income = Income::factory()->currentSelfEmployed()->make(['business_name' => "Sam's Combovers"]);

        $nfIncome = $this->getEmployerIncomeDetails([$income], ['employment_status' => ['Self-Employed - Company' => 'self_employed']], '');

        $this->assertEquals("Sam's Combovers", $nfIncome['employer_name']);
    }

    /** @test */
    public function it_uses_nature_of_business_as_job_description_if_self_employed()
    {
        $income = Income::factory()->currentSelfEmployed()->make(['nature_of_business' => 'Terrible Haircuts']);

        $nfIncome = $this->getEmployerIncomeDetails([$income], ['employment_status' => ['Self-Employed - Company' => 'self_employed']], '');

        $this->assertEquals('Terrible Haircuts', $nfIncome['job_description']);
    }

    /**
     * @test
     *
     * @dataProvider incomeFrequencyProvider
     */
    public function it_correctly_defaults_income_frequency_to_monthly(string $frequency, string $expected): void
    {
        $income = Income::factory()->currentPaygEmployment()->make(['income_period' => $frequency]);

        $nfIncome = $this->getEmployerIncomeDetails(
            [$income],
            ['income_frequency' => [
                'Weekly' => 'weekly',
                'Fortnightly' => 'fortnightly',
                'Monthly' => 'monthly',
                'Annual' => 'monthly',
            ]],
            ''
        );

        $this->assertSame($expected, $nfIncome['income_frequency']);
    }

    /** @test */
    public function it_correctly_sets_the_nbs_and_borrower_income()
    {
        $application = Application::factory()->consumerNonBorrowingSpouse()->create();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make(['net_monthly_amount' => 50442.0])
        )->application()->associate($application);

        $application->getNonBorrower()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make(['net_monthly_amount' => 10250.0])
        )->application()->associate($application);

        $result = $this->getApplicantEmployerDetails(
            $application->people,
            [
                'employment_status' => ['Full-Time' => 'permanent'],
                'income_frequency' => ['Monthly' => 'monthly'],
            ]
        );

        $this->assertSame(50442, $result['income_after_tax']);
        $this->assertSame(10250, $result['partner_income_after_tax']);
    }

    /** @test */
    public function it_excludes_previous_income_in_getting_the_income_per_tax(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make(['net_monthly_amount' => 50442.0])
        )->application()->associate($application);

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->secondaryAgePension()->make(['net_monthly_amount' => 10000.0])
        )->application()->associate($application);

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->previousPaygEmployment()->make(['net_monthly_amount' => 12000.0])
        )->application()->associate($application);

        $result = $this->getApplicantEmployerDetails(
            $application->people,
            [
                'employment_status' => ['Full-Time' => 'permanent'],
                'income_frequency' => ['Monthly' => 'monthly'],
            ]
        );

        $this->assertSame(60442, $result['income_after_tax']);
    }

    /** @test */
    public function it_defaults_duration_months_when_its_zero(): void
    {
        Carbon::setTestNow('2023-06-20');
        $application = Application::factory()->consumerIndividual()->create();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make(['start_date' => '2023-06-01'])
        )->application()->associate($application);

        $result = $this->getApplicantEmployerDetails(
            $application->people,
            [
                'employment_status' => ['Full-Time' => 'permanent'],
                'income_frequency' => ['Monthly' => 'monthly'],
            ]
        );

        $this->assertEquals(1, $result['duration_months']);
    }

    /** @test */
    public function it_correctly_gets_duration_months(): void
    {
        Carbon::setTestNow('2023-06-20');
        $application = Application::factory()->consumerIndividual()->create();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make(['start_date' => '2015-06-01'])
        )->application()->associate($application);

        $result = $this->getApplicantEmployerDetails(
            $application->people,
            [
                'employment_status' => ['Full-Time' => 'permanent'],
                'income_frequency' => ['Monthly' => 'monthly'],
            ]
        );

        $this->assertSame(96, $result['duration_months']);
    }

    /** @test */
    public function it_correctly_sets_debts_to_be_paid_out_yes()
    {
        $application = Application::factory()->has(
            NodifiLiability::factory()->count(4)->creditCard()->state(new Sequence(
                [
                    'amount_owing' => 1000,
                    'to_be_paid_out' => 'Yes',
                ],
                [
                    'amount_owing' => 12345,
                    'to_be_paid_out' => 'No',
                ],
                [
                    'amount_owing' => 123456.1,
                    'to_be_paid_out' => 'Yes',
                ],
                [
                    'amount_owing' => 123456.126,
                    'to_be_paid_out' => 'Yes',
                ]
            ))
        )->create();

        $nfDebts = $this->getDebtsDetails($application->liabilities);

        $this->assertSame('Credit Card', $nfDebts['debt_payee_1']);
        $this->assertSame('1000.00', $nfDebts['debt_amount_1']);
        $this->assertSame('Credit Card', $nfDebts['debt_payee_2']);
        $this->assertSame('123456.10', $nfDebts['debt_amount_2']);
        $this->assertSame('Credit Card', $nfDebts['debt_payee_3']);
        $this->assertSame('123456.12', $nfDebts['debt_amount_3']);
    }

    /** @test */
    public function it_returns_current_months_only_for_length_residence(): void
    {
        Carbon::setTestNow('2023-06-20');
        $application = Application::factory()->consumerIndividual()->create();
        $application->incomes()->delete();
        $application->occupancies()->delete();

        // Occupancies
        $application->primaryApplicant()->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2022-01-01'),
            ])
        )->application()->associate($application);

        $application->primaryApplicant()->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->previous()->create([
                'start_date' => Date::parse('2013-01-01'),
                'end_date' => Date::parse('2020-03-01'),
            ])
        )->application()->associate($application);

        $this->assertSame(17, $this->getLengthResidence($application->primaryApplicant()->occupancies));
    }

    /** @test */
    public function it_defaults_current_length_residence_month_into_one(): void
    {
        Carbon::setTestNow('2024-01-05');
        $application = Application::factory()->consumerIndividual()->create();
        $application->incomes()->delete();
        $application->occupancies()->delete();

        // Occupancies
        $application->primaryApplicant()->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2023-12-20'),
            ])
        )->application()->associate($application);

        $application->primaryApplicant()->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->previous()->create([
                'start_date' => Date::parse('2018-02-01'),
                'end_date' => Date::parse('2023-12-19'),
            ])
        )->application()->associate($application);

        $this->assertSame(1, $this->getLengthResidence($application->primaryApplicant()->occupancies));
    }

    /** @test */
    public function it_correctly_maps_address_details(): void
    {
        Carbon::setTestNow('2023-06-20');

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_NOW_FINANCE);

        $this->assertMatchesJsonSnapshot($this->getAddresses($application->primaryApplicant()->occupancies, [
            'state' => ['Western Australia' => 'WA', 'South Australia' => 'SA'],
            'street' => ['ALLEY'],
        ], ''));
    }

    /** @test */
    public function it_correctly_sets_address_unit_number(): void
    {
        Carbon::setTestNow('2023-06-20');

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_NOW_FINANCE);

        $application->primaryApplicant()->occupancies->first->isCurrent()->address->update([
            'street_number' => '3/45',
        ]);

        $details = $this->getAddresses($application->primaryApplicant()->occupancies, [
            'state' => ['Western Australia' => 'WA', 'South Australia' => 'SA'],
            'street' => ['ALLEY'],
        ], '');

        $this->assertSame('3', $details['current_unit_number']);
        $this->assertSame('45', $details['current_street_number']);
    }

    /** @test */
    public function it_sets_address_unit_number_to_null_when_it_doesnt_have(): void
    {
        Carbon::setTestNow('2023-06-20');

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_NOW_FINANCE);

        $application->primaryApplicant()->occupancies->first->isCurrent()->address->update([
            'street_number' => '45',
        ]);

        $details = $this->getAddresses($application->primaryApplicant()->occupancies, [
            'state' => ['Western Australia' => 'WA', 'South Australia' => 'SA'],
            'street' => ['ALLEY'],
        ], '');

        $this->assertSame('null', $details['current_unit_number']);
        $this->assertSame('45', $details['current_street_number']);
    }

    /** @test */
    public function it_correctly_returns_value_of_lender_specific_field(): void
    {
        Carbon::setTestNow('2023-06-20');
        $application = Application::factory()->consumerIndividual()->create();

        $application->loan->update([
            'lender' => [
                'nowFinance' => [
                    'additionalLoanAmount' => Money::make(5000),
                    'additionalLoanPurpose' => AdditionalLoanPurpose::Other,
                    'additionalDescription' => 'Education',
                    'otherLoanPurposeDescription' => 'Renovation',
                ],
            ],
            'personal_loan_reason' => 'Debt Consolidation',
        ]);

        // Occupancies
        $application->primaryApplicant()->liabilities()->save(
            NodifiLiability::factory()->creditCard()->create([
                'interest_rate' => 5,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'Latitude',
                'lender' => [
                    'moneyPlace' => [
                        'creditCardPayments' => CreditCardPayment::ahead(),
                    ],
                ],
            ])
        )->application()->associate($application);

        $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
        $payload = $accessSeeker->setPayload();

        $this->assertSame(5000, $payload['additional_loan_purpose']['loan_amount']);
        $this->assertSame(AdditionalLoanPurpose::Other, $payload['additional_loan_purpose']['loan_purpose']);
        $this->assertSame('Education', $payload['additional_loan_purpose']['description']);
        $this->assertSame('Renovation', $payload['loan_purpose_description']);
    }

    /** @test */
    public function it_correctly_returns_additional_loan_purpose(): void
    {
        Carbon::setTestNow('2023-06-20');
        $application = Application::factory()->consumerIndividual()->create();

        $application->loan->update([
            'lender' => [
                'nowFinance' => [
                    'additionalLoanAmount' => Money::make(5000),
                    'additionalLoanPurpose' => AdditionalLoanPurpose::Other,
                    'additionalDescription' => 'Education',
                ],
            ],
            'personal_loan_reason' => 'Debt Consolidation',
        ]);

        $application->primaryApplicant()->liabilities()->save(
            NodifiLiability::factory()->creditCard()->create([
                'amount_owing' => 5000,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'Latitude',
                'lender' => [
                    'moneyPlace' => [
                        'creditCardPayments' => CreditCardPayment::ahead(),
                    ],
                ],
            ])
        )->application()->associate($application);

        $application->primaryApplicant()->liabilities()->save(
            NodifiLiability::factory()->creditCard()->create([
                'amount_owing' => 6000,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'Latitude',
                'lender' => [
                    'moneyPlace' => [
                        'creditCardPayments' => CreditCardPayment::ahead(),
                    ],
                ],
            ])
        )->application()->associate($application);

        $application->primaryApplicant()->liabilities()->save(
            NodifiLiability::factory()->creditCard()->create([
                'amount_owing' => 1000,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'Latitude',
                'lender' => [
                    'moneyPlace' => [
                        'creditCardPayments' => CreditCardPayment::ahead(),
                    ],
                ],
            ])
        )->application()->associate($application);

        $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
        $payload = $accessSeeker->setPayload();

        $this->assertSame(5000, $payload['additional_loan_purpose']['loan_amount']);
        $this->assertSame(AdditionalLoanPurpose::Other, $payload['additional_loan_purpose']['loan_purpose']);
        $this->assertSame('Education', $payload['additional_loan_purpose']['description']);
    }

    /** @test */
    public function it_does_not_return_additional_loan_purpose_if_conditions_arent_met(): void
    {
        Carbon::setTestNow('2023-06-20');
        $application = Application::factory()->consumerIndividual()->create();

        // Liabilities
        $application->primaryApplicant()->liabilities()->save(
            NodifiLiability::factory()->creditCard()->create([
                'interest_rate' => 5,
                'to_be_paid_out' => 'No',
                'financial_institution' => 'Latitude',
                'lender' => [
                    'moneyPlace' => [
                        'creditCardPayments' => CreditCardPayment::ahead(),
                    ],
                ],
            ])
        )->application()->associate($application);

        $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
        $payload = $accessSeeker->setPayload();

        $this->assertEmpty($payload['additional_loan_purpose']);
    }

    /** @test */
    public function it_returns_secondary_income_if_previous_income_is_null_for_income_details(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make()
        )->application()->associate($application);

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->secondaryPaygEmployment()->make()
        )->application()->associate($application);

        $result = $this->getEmployerIncomeDetails($application->primaryApplicant()->incomes()->get(), ['employment_status' => ['Self-Employed - Company' => 'self_employed']], '');

        $this->assertArrayHasKey('previous_employment_status', $result);
    }

    /** @test */
    public function it_returns_secondary_income_if_previous_income_is_null_for_duration_monts(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->make([
                'start_date' => '2023-10-01',
            ])
        )->application()->associate($application);

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->secondaryPaygEmployment()->make([
                'start_date' => '2020-10-01',
                'end_date' => '2023-10-31',
            ])
        )->application()->associate($application);

        $result = $this->getApplicantEmployerDetails(
            $application->people,
            [
                'employment_status' => ['Full-Time' => 'permanent'],
                'income_frequency' => ['Monthly' => 'monthly'],
            ]
        );

        $this->assertSame(36, $result['previous_duration_months']);
    }

    /** @test */
    public function it_returns_secondary_income_if_previous_income_is_null_for_centrelink(): void
    {
        $application = Application::factory()->consumerIndividual()->create();
        $application->incomes()->delete();

        $application->incomes()->save(
            $income1 = Income::factory()->currentPaygEmployment()->make([
                'start_date' => '2023-10-01',
            ])
        );
        $income1->people()->attach($application->primaryApplicant());
        $income1->save();

        $application->incomes()->save(
            $income2 = Income::factory()->secondaryAgePension()->make([
                'start_date' => '2020-10-01',
                'end_date' => '2023-10-31',
                'employment_job_status' => (string) EmploymentJobStatus::otherIncome(),
            ])
        );
        $income2->people()->attach($application->primaryApplicant());
        $income2->save();

        $result = $this->getEmployerIncomeDetails(
            $application->primaryApplicant()->incomes()->get(),
            LenderHelpers::getEnumValues('NowFinance'),
            ''
        );

        $this->assertEmpty($application->incomes->first->isPrevious());
        $this->assertSame('other', $result['previous_employment_status']);
    }

    /**
     * @test
     *
     * @dataProvider personalLoanReasonProvider
     */
    public function it_correctly_set_loan_purpose_description_as_personal_loan_reason_when_its_not_being_set(
        string $personalLoanReason,
        string $expectedMapping,
        string $expectedLoanDescription
    ): void {
        Carbon::setTestNow('2023-06-20');
        $application = Application::factory()->consumerIndividual()->create();

        $application->loan->update([
            'personal_loan_reason' => $personalLoanReason,
            'lender' => [
                'nowFinance' => [
                    'otherLoanPurposeDescription' => null,
                ],
            ],
        ]);

        $accessSeeker = new AccessSeeker($application, LenderHelpers::getEnumValues('NowFinance'));
        $payload = $accessSeeker->setPayload();

        $this->assertSame($expectedMapping, $payload['loan_purpose']->value);
        $this->assertSame($expectedLoanDescription, $payload['loan_purpose_description']);
    }

    /** @test */
    public function it_correctly_sets_the_state_to_current_address_state_when_it_is_outside_au(): void
    {
        Carbon::setTestNow('2023-06-20');

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_NOW_FINANCE);

        $application->primaryApplicant()->occupancies->first->isCurrent()->address->update([
            'state' => 'South Australia',
        ]);

        $application->primaryApplicant()->occupancies->first->isPrevious()->address->update([
            'state' => 'Outside Australia',
        ]);

        $addresses = $this->getAddresses($application->primaryApplicant()->occupancies, [
            'state' => ['Western Australia' => 'WA', 'South Australia' => 'SA'],
            'street' => ['ALLEY'],
        ], '');

        $this->assertSame('SA', $addresses['previous_state']);
    }

    public function monthlyFrequencyValueProvider(): iterable
    {
        return [
            'Monthly' => ['Monthly', 12345.00, 12345.00],
            'Annual' => ['Annual', 12345.00, 1029.00],
            'Weekly' => ['Weekly', 12345.00, 53495.00],
            'Fortnightly' => ['Fortnightly', 12345.00, 26748.00],
            'Daily' => ['Daily', 543.00, 16516.00],
            'Quarterly' => ['Quarterly', 123.00, 41.00],
        ];
    }

    public function incomeFrequencyProvider(): iterable
    {
        return [
            'Monthly' => ['Monthly', 'monthly'],
            'Annual' => ['Annual', 'monthly'],
            'Weekly' => ['Weekly', 'monthly'],
            'Fortnightly' => ['Fortnightly', 'monthly'],
        ];
    }

    public function personalLoanReasonProvider(): iterable
    {
        return [
            'Vehicle Repairs' => ['Vehicle Repairs', 'Other', 'Vehicle Repairs'],
            'Solar Energy' => ['Solar Energy', 'Other', 'Solar Energy'],
            'Tax Debt' => ['Tax Debt', 'Other', 'Tax Debt'],
        ];
    }
}
