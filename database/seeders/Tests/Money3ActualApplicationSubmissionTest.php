<?php

namespace Database\Seeders\Tests;

use App\Enums\LenderSlug;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Connector;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Lender;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Business as KindsBusiness;
use App\Nodifi\Enum\Kinds\Income as KindsIncome;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\User;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class Money3ActualApplicationSubmissionTest extends Seeder
{
    public function run(): void
    {
        $this->call(TermSeeder::class);

        $user = User::firstWhere('username', 'testing.admin');

        Connector::factory()->active()->money3()->create([
            'owner_user_id' => $user->id,
        ]);

        $this->seedApplication($user, 'api-secured-money-3', LoanType::assetFinance());
    }

    private function seedApplication(
        User $user,
        string $lenderSlug,
        ?LoanType $loanType = null,
    ): void {
        $loanType ??= LoanType::unsecured();

        $loanReason = 'Travel';
        $streetType = 'St';
        $loanAmount = 20000;
        $firstName = Fake()->firstName();
        $lastName = Fake()->lastName();
        $email = 'johnsmith@emailaddress.com';
        $otherIncomeState = 'secondaryPaygEmployment';
        $otherPhone = '0413688492';
        $saleType = 'Private Sale';

        // Application
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->withCommitments()->withFlowStatuses()->create([
            'owner_user_id' => $user->id,
        ]);

        // User
        $user->update([
            'first_name' => 'Testing',
            'last_name' => 'Admin',
        ]);

        // Loans
        $loan = $application->loan()->save(
            Loan::factory()->consumerIndividual()->create([
                'selected_lender_quote_algorithm_slug' => $lenderSlug,
                'loan_type' => (string) $loanType,
                'bank_account_number' => '263692563',
                'requested_broker_fee' => 1100.50,
                'bank_bsb_number' => '085436',
                'customer_discount_rate' => 65,
                'personal_loan_reason' => $loanReason,
                'sale_type' => $saleType,
                'quoted_term_months' => 36,
                'requested_term_months' => 36,
                'actual_term_months' => 36,
                'requested_required_loan_amount' => $loanAmount,
                'actual_required_loan_amount' => $loanAmount,
                'quoted_balloon' => 3000,
                'requested_balloon' => 3000,
                'actual_balloon' => 3000,
                'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Money3->value),
            ])
        );

        // Purchases
        $application->purchases()->save(
            Purchase::factory()->motorVehicle()->create([
                'body_type' => 'SUV',
                'fuel_type' => 'Gasoline',
                'transmission' => 'Automatic',
            ])
        );

        // People
        $primary = $application->people()->save(
            Person::factory()->consumerIndividual()->primaryPerson()->create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'date_of_birth' => Date::parse('1945-03-22'), //  Used for credit checks in Society One UAT API
                'drivers_licence_number' => 'DT5566889', //  Used for credit checks in Society One UAT API
                'middle_name' => 'FFFPPPFFFPFP RSONE', // Used for credit checks in the Plenti uat API.
                'email' => $email,
                'drivers_licence_card_number' => '7410515',
                'medicare_colour_of_card' => MedicareColourOfCard::green(),
                'medicare_position_on_card' => 1,
                'medicare_expiry' => Date::now()->addYears(3),
                'drivers_licence_expiry' => Date::now()->addYears(3),
                'bankruptcy_declared_date' => Date::now()->subYears(3),
                'other_phone' => $otherPhone,
            ])
        );

        /** @var \App\Models\Application\Person */
        $secondary = $application->people()->save(
            Person::factory()->consumerIndividual()->secondaryPerson()->create([
                'kind_id' => '3-6',
                'middle_name' => 'FFFPPPFFFPFP RSONE', // Used for credit checks in the Plenti uat API.
                'medicare_colour_of_card' => MedicareColourOfCard::blue(),
                'bankruptcy_declared_date' => Date::now()->subYears(3),
                'other_phone' => $otherPhone,
            ])
        );

        // Occupancies
        $currentOccupancy = $primary->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2022-01-01'),
            ])
        );
        $previousOccupancy = $primary->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->previous()->create([
                'start_date' => Date::parse('2013-01-01'),
                'end_date' => Date::parse('2020-03-01'),
            ])
        );

        // Addresses
        $currentAddress = $application->addresses()->save(
            Address::factory()->create([
                'street_number' => '6', //  Used for credit checks in Society One uat API
                'street_name' => 'Halton', //  Used for credit checks in Society One uat API
                'street_type' => $streetType,
                'suburb' => 'Balcatta', //  Used for credit checks in Society One uat API
                'state' => 'Western Australia', //  Used for credit checks in Society One uat API
                'postcode' => '6021',
                'country' => 'Australia',
            ])
        );
        $currentAddress->occupancies()->save($currentOccupancy);
        $previousAddress = $application->addresses()->save(
            Address::factory()->create([
                'street_number' => '111',
                'street_name' => 'Haydn',
                'street_type' => 'Road',
                'suburb' => 'Payneham South',
                'state' => 'South Australia',
                'postcode' => '5070',
                'country' => 'Australia',
            ])
        );
        $previousAddress->occupancies()->save($previousOccupancy);

        $currentOccupancy->load('address.application');
        $previousOccupancy->load('address.application');

        $secondary->occupancies()->save($currentOccupancy->replicate());
        $secondary->occupancies()->save($previousOccupancy->replicate());

        // Incomes
        $primary->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'abn' => '98227389',
                'employment_contact_person' => 'Abbigail Casper',
                'contact_person_direct_mobile' => '9958757696',
                'job_title' => 'Developer',
                'estimated_term_in_months' => null,
                'employment_on_probation' => 'No',
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ])
        )->application()->associate($application)->save();
        $primary->incomes()->save(
            Income::factory()->states([$otherIncomeState])->create([
                'abn' => '98227389',
                'employment_contact_person' => 'Abbigail Casper',
                'contact_person_direct_mobile' => '9958757696',
                'job_title' => 'Developer',
                'employment_job_status' => 'Full-Time',
                'employment_on_probation' => 'No',
                'gross_annual_income' => 12123,
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
                'start_date' => '2018-01-01',
                'end_date' => null,
                'estimated_term_in_months' => null,
            ])
        )->application()->associate($application)->save();
        $primary->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'abn' => '98227389',
                'employment_contact_person' => 'Abbigail Casper',
                'contact_person_direct_mobile' => '9958757696',
                'job_title' => 'Developer',
                'employment_on_probation' => 'No',
                'estimated_term_in_months' => null,
                'income_situation' => IncomeSituation::previous()->value,
                'gross_annual_income' => 50300,
                'start_date' => '2012-01-01',
                'end_date' => '2012-12-31',
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ])
        )->application()->associate($application)->save();
        $secondary->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'abn' => '98227389',
                'employment_contact_person' => 'Abbigail Casper',
                'contact_person_direct_mobile' => '9958757696',
                'job_title' => 'Developer',
                'employment_on_probation' => 'No',
                'estimated_term_in_months' => null,
                'start_date' => '2018-02-21',
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ])
        )->application()->associate($application)->save();

        // Expenses
        $expense1 = $primary->expenses()->save(
            Expense::factory()->livingExpenses()->create()
        );
        $expense2 = $primary->expenses()->save(
            Expense::factory()->mortgageInvestment()->create()
        );
        $expense3 = $primary->expenses()->save(
            Expense::factory()->fuelCard()->create()
        );
        $expense4 = $primary->expenses()->save(
            Expense::factory()->renterAgent()->create()
        );
        $expense5 = $primary->expenses()->save(
            Expense::factory()->mortgageOwner()->create()
        );
        $expense6 = $secondary->expenses()->save(
            Expense::factory()->livingExpenses()->create()
        );
        $application->expenses()->save($expense1);
        $application->expenses()->save($expense2);
        $application->expenses()->save($expense3);
        $application->expenses()->save($expense4);
        $application->expenses()->save($expense5);
        $application->expenses()->save($expense6);

        // Liabilities
        $liability1 = $primary->liabilities()->save(
            Liability::factory()->mortgageInvestment()->create([
                'interest_rate' => 3.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'Afterpay',
            ])
        );
        $liability2 = $primary->liabilities()->save(
            Liability::factory()->creditCard()->create([
                'interest_rate' => 5,
                'to_be_paid_out' => 'No',
                'financial_institution' => 'Latitude',
            ])
        );
        $liability3 = $primary->liabilities()->save(
            Liability::factory()->mortgageOwner()->create()
        );
        $liability1->expenses()->save($expense1);
        $liability2->expenses()->save($expense2);
        $liability3->expenses()->save($expense5);

        $secondary->liabilities()->save($liability3);

        // Assets
        $asset1 = $primary->assets()->save(
            Asset::factory()->investmentProperty()->create()
        );
        $asset1->liabilities()->attach($liability1);
        $asset1->save();
        $asset2 = $primary->assets()->save(
            Asset::factory()->investmentProperty()->create()
        );
        $asset2->liabilities()->attach($liability1);
        $asset2->save();
        $primary->assets()->save(
            Asset::factory()->personalAccount()->create()
        );
        $asset3 = $primary->assets()->save(
            Asset::factory()->ownerOccupied()->create()
        );
        $asset3->liabilities()->attach($liability3);
        $asset3->save();

        $previousAddress->assets()->save($asset3);

        $secondary->assets()->save($asset3);

        // Businesses
        $application->businesses()->save(
            Business::factory()->create()
        );
        $application->businesses()->save(
            Business::factory()->create()
        );
        $application->businesses()->save(
            Business::factory()->create()
        );
        $primaryBusiness = $application->businesses()->save(
            Business::factory()->create([
                'kind_id' => KindsBusiness::company()->value,
            ])
        );

        // Business Incomes
        $primaryBusiness->incomes()->save(
            Income::factory()->create([
                'kind_id' => KindsIncome::businessIncome()->value,
                'income_situation' => IncomeSituation::previous()->value,
                'start_date' => '2012-01-01',
                'end_date' => '2012-12-31',
            ])
        );
        $primaryBusiness->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'kind_id' => KindsIncome::businessIncome()->value,
                'income_situation' => IncomeSituation::current()->value,
                'start_date' => '2018-01-01',
                'end_date' => null,
                'gross_annual_income' => 100000,
            ])
        );
        $primaryBusiness->incomes()->save(
            Income::factory()->create([
                'kind_id' => KindsIncome::businessIncome()->value,
                'income_situation' => IncomeSituation::current()->value,
                'start_date' => '2019-01-01',
                'end_date' => null,
                'gross_annual_income' => 200000,
            ])
        );

        // Parts
        $part = $application->parts()->save(
            Part::factory()->consumerIndividual()->make()
        );
        $part->parent()->associate($loan);
        $part->child()->associate($primary);
        $part->save();

        $part2 = $application->parts()->save(
            Part::factory()->individualPriority1()->make()
        );
        $part2->parent()->associate($application);
        $part2->child()->associate($primaryBusiness);
        $part2->save();

        $part3 = $application->parts()->save(
            Part::factory()->individualPriority2()->make()
        );
        $part3->parent()->associate($loan);
        $part3->child()->associate($secondary);
        $part3->save();

        Service::$routeName = 'calculate';
        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    }
}
