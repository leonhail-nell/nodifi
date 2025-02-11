<?php

declare(strict_types=1);

namespace Database\Seeders\Tests;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Connector;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\User;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class PepperCommercialSoleTraderApplicationTestSeeder extends Seeder
{
    public const APPLICATION_SECURED = '51b0dd12-40eb-4141-aacf-273b080iuy7d';

    public function run(): void
    {
        $this->call(TermSeeder::class);

        $user = User::firstWhere('username', 'testing.admin');

        Connector::factory()->active()->pepperCommercial()->create([
            'owner_user_id' => $user->id,
        ]);

        $this->seedApplication($user, static::APPLICATION_SECURED, 'nod-asset-pepper', LoanType::assetFinance());
    }

    private function seedApplication(
        User $user,
        string $guid,
        string $lenderSlug,
        ?LoanType $loanType = null,
    ): void {
        $loanType ??= LoanType::assetFinance();

        // Application
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetLender()->withCommitments()->withFlowStatuses()->create([
            'guid' => $guid,
            'owner_user_id' => $user->id,
        ]);

        // Loans
        $loan = $application->loan()->save(
            Loan::factory()->commercialSoleTrader()->create([
                'actual_lender_id' => LenderQuoteAlgorithm::where('slug', $lenderSlug)->value('lender_id'),
                'selected_lender_quote_algorithm_slug' => $lenderSlug,
                'loan_type' => (string) $loanType,
                'bank_account_number' => '263692563',
                'requested_broker_fee' => 1100.50,
                'bank_bsb_number' => '085436',
                'customer_discount_rate' => 2.0,
                'sale_type' => (string) SaleType::dealer(),
                'quoted_bank_fees' => 300,
                'quoted_term_months' => 36,
                'requested_term_months' => 36,
                'actual_term_months' => 36,
                'requested_required_loan_amount' => 50000.50,
                'actual_required_loan_amount' => 55000.95,
                'quoted_balloon' => 200,
                'requested_balloon' => 3000,
                'actual_balloon' => 3000,
                'lender_pepper_risk_tier' => 'A',
                'quoted_base_rate' => 7.23,
                'actual_base_rate' => 8.23,
                'requested_writing_rate' => 7.50,
            ])
        );

        // Purchases
        $application->purchases()->save(
            Purchase::factory()->motorVehicle()->make([
                'trade_in_description' => 'trade in description',
                'description' => 'purchase description',
                'purchase_price' => 25000,
                'trade_in_amount' => 550,
                'cash_deposit' => 200,
                'payout_amount' => 1000,
                'condition' => (string) Condition::new(),
                'nvic' => '06E719',
                'make' => 'TESLA',
                'model' => 'MODEL S',
                'variant' => 'TESLA MODEL S PERFORMANCE MY19 UPDATE 5D SEDAN NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC',
                'year_of_manufacture' => '2019',
            ])
        );

        // People
        $primary = $application->people()->save(
            Person::factory()->primaryPerson()->create([
                'first_name' => 'Christopher',
                'last_name' => 'Simsarelli',
                'date_of_birth' => Date::parse('1990-11-10'),
                'drivers_licence_number' => 'DT5566889',
                'middle_name' => 'FFFPPPFFFPFP RSONE',
                'email' => 'chris@simsarelli.test',
                'lender_plenti_residency' => 'auPermanentResident',
                'drivers_licence_card_number' => '7410515',
                'medicare_colour_of_card' => MedicareColourOfCard::green(),
                'medicare_position_on_card' => 1,
                'medicare_expiry' => Date::now()->addYears(3),
                'drivers_licence_expiry' => Date::now()->addYears(3),
                'other_phone' => '0400000000',
                'lender_pepper_purpose' => 'Purchase the asset',
                'mobile_phone' => '0413688492',
                'gender' => (string) Gender::male(),
                'marital_status' => (string) MaritalStatus::single(),
                'passport_number' => '9784282000477',
                'passport_expiry' => '2027-12-20',
            ])
        );

        // Addresses
        $currentAddress = $application->addresses()->save(
            Address::factory()->business()->create()
        );

        // Occupancies
        $currentOccupancy = $primary->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'residential_situation' => (string) ResidentialSituation::renterPrivate(),
                'start_date' => Date::parse('2010-01-01'),
            ])
        );

        $currentOccupancy->application()->associate($application);
        $currentAddress->occupancies()->save($currentOccupancy);

        // Person Income
        $primary->incomes()->save(
            $directorIncome = Income::factory()->currentCompanyDirectorIncome()->create([
                'abn' => '85661663681',
                'start_date' => '2001-08-01',
                'employment_contact_person' => 'Halie Okuneva',
                'job_title' => 'Director',
                'end_date' => null,
                'employer_name' => 'Test Employer',
            ])
        )->application()->associate($application)->save();

        $currentAddress->incomes()->save($directorIncome);

        $liability4 = $primary->liabilities()->save(
            Liability::factory()->carLoan()->create([
                'application_id' => $application->id,
                'interest_rate' => 4.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'AMP',
                'end_date' => '2009-08-06',
            ])
        );

        $asset4 = $primary->assets()->save(
            Asset::factory()->vehicleMotor()->create([
                'application_id' => $application->id,
            ])
        );

        $asset4->liabilities()->attach($liability4);
        $asset4->save();

        // Expense
        $expense1 = $primary->expenses()->save(
            Expense::factory()->carLoan()->create([])
        );
        $application->expenses()->save($expense1);
        $liability4->expenses()->save($expense1);

        // Parts
        $part2 = $application->parts()->save(
            Part::factory()->individualPriority1()->make()
        );
        $part2->parent()->associate($loan);
        $part2->child()->associate($primary);
        $part2->save();

        // Reference
        $application->references()->save(
            Reference::factory()->accountant()->create()
        );

        $application->references()->save(
            Reference::factory()->landlord()->create()
        );

        CalculationEngine::calculateValuesInApplication($application);
    }
}
