<?php

declare(strict_types=1);

namespace Database\Seeders\Tests;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BeneficiaryType;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\HouseholdReason;
use App\Lenders\Integrations\Macquarie\Enum\LicenceType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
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
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\User;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class MacquarieConsumerApplicationTestSeeder extends Seeder
{
    public const APPLICATION_SECURED_MACQUARIE = 'b3cefa7c-5e47-4eaa-a995-175997eba7e9';

    public function run(): void
    {
        $this->call(TermSeeder::class);

        $user = User::firstWhere('username', 'testing.admin');

        Connector::factory()->active()->macquarie()->create([
            'owner_user_id' => $user->id,
        ]);

        $this->seedApplication($user, static::APPLICATION_SECURED_MACQUARIE, 'nod-asset-macquarie', LoanType::assetFinance());
    }

    private function seedApplication(
        User $user,
        string $guid,
        string $lenderSlug,
        ?LoanType $loanType = null,
    ): void {
        $loanType ??= LoanType::unsecured();

        $loanReason = 'Travel';
        $streetType = 'St';
        $loanAmount = 20000;
        $firstName = 'Kenneth';
        $lastName = 'Change';
        $email = 'johnsmith@emailaddress.com';
        $otherIncomeState = 'secondaryPaygEmployment';
        $otherPhone = '0284371494';
        $saleType = 'Private Sale';

        // Application
        /** @var \App\Models\Application\Application */
        $application = Application::factory()
            ->withCommitments()
            ->withFlowStatuses()
            ->withActiveLenderSubmission(LenderSlug::Macquarie)
            ->create([
                'guid' => $guid,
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
                'actual_lender_id' => LenderQuoteAlgorithm::where('slug', $lenderSlug)->value('lender_id'),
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
                'quoted_bank_fees' => 1000,
                'requested_writing_rate' => 3.23,
                'quoted_base_rate' => 7.23,
                'actual_base_rate' => 8.23,
            ])
        );
        $application->purchases()->save(
            Purchase::factory()->motorVehicle()->make([
                'purchase_price' => 45000,
                'serial_number' => null,
                'nvic' => '06E719',
                'make' => 'TESLA',
                'model' => 'MODEL S',
                'variant' => 'TESLA MODEL S PERFORMANCE MY19 UPDATE 5D SEDAN NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC',
                'year_of_manufacture' => '2019',
                'lender' => [
                    'macquarie' => [
                        'assetSubtype' => AssetSubtype::motovCarsOtherCarsAu(),
                        'bodyType' => BodyType::hatch(),
                        'lvrBand' => LvrBand::bandA(),
                    ],
                ],
            ])
        );

        // People
        $primary = $application->people()->save(
            Person::factory()->consumerIndividual()->primaryPerson()->create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'date_of_birth' => Date::parse('1990-12-10'),
                'drivers_licence_number' => 'DT5566889',
                'middle_name' => 'FFFPPPFFFPFP RSONE',
                'email' => $email,
                'drivers_licence_card_number' => '7410515',
                'medicare_colour_of_card' => MedicareColourOfCard::green(),
                'medicare_position_on_card' => 1,
                'medicare_expiry' => Date::now()->addYears(3),
                'drivers_licence_expiry' => Date::now()->addYears(3),
                'other_phone' => $otherPhone,
                'gender' => (string) Gender::male(),
                'marital_status' => (string) MaritalStatus::married(),
                'lender' => [
                    'macquarie' => [
                        'otherHasCircumstancesChanging' => YesNo::yes(),
                        'driversLicenceType' => LicenceType::full(),
                        'beneficiaryType' => BeneficiaryType::class(),
                        'name' => $firstName.' '.$lastName,
                    ],
                ],
                'mobile_phone' => '0413688493',
            ])
        );

        /** @var \App\Models\Application\Person */
        $secondary = $application->people()->save(
            Person::factory()->secondaryPerson()->create([
                'middle_name' => 'FFFPPPFFFPFP RSONE', // Used for credit checks in the Plenti uat API.
                'medicare_colour_of_card' => MedicareColourOfCard::blue(),
                'other_phone' => $otherPhone,
                'email' => 'james@secondary.com',
                'date_of_birth' => Date::parse('1992-12-10'),
                'drivers_licence_card_number' => '7410567',
                'drivers_licence_number' => 'DT5566877',
                'marital_status' => (string) MaritalStatus::married(),
                'gender' => (string) Gender::male(),
                'lender' => [
                    'macquarie' => [
                        'otherHasCircumstancesChanging' => YesNo::yes(),
                        'driversLicenceType' => LicenceType::full(),
                        'beneficiaryType' => BeneficiaryType::class(),
                        'name' => $firstName.' '.$lastName,
                    ],
                ],
                'mobile_phone' => '0413688494',
            ])
        );

        /** @var \App\Models\Application\Person */
        $nonBorrower = $application->people()->save(
            Person::factory()->nonBorrowingSpouse()->create([
                'kind_id' => (string) PersonKind::individual(),
                'first_name' => 'John',
                'last_name' => 'Doe',
                'middle_name' => 'FFFPPPFFFPFP RSONE', // Used for credit checks in the Plenti uat API.
                'medicare_colour_of_card' => MedicareColourOfCard::blue(),
                'other_phone' => $otherPhone,
                'email' => 'james@secondary.com',
                'date_of_birth' => Date::parse('1992-12-10'),
                'drivers_licence_card_number' => '7410567',
                'drivers_licence_number' => 'DT5566877',
                'marital_status' => (string) MaritalStatus::married(),
                'gender' => (string) Gender::male(),
                'lender' => [
                    'macquarie' => [
                        'otherHasCircumstancesChanging' => YesNo::yes(),
                        'driversLicenceType' => LicenceType::full(),
                        'beneficiaryType' => BeneficiaryType::class(),
                        'name' => $firstName.' '.$lastName,
                    ],
                ],
                'mobile_phone' => '0413688495',
            ])
        );

        // Occupancies
        $currentOccupancy = $primary->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2022-01-01'),
                'application_id' => $application->id,
            ])
        );

        $previousOccupancy = $primary->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->previous()->create([
                'start_date' => Date::parse('2013-01-01'),
                'end_date' => Date::parse('2020-03-01'),
                'application_id' => $application->id,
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

        // References
        $currentAddress->references()->save(
            Reference::factory()->make()
        );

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

        // References
        $previousAddress->references()->save(
            Reference::factory()->make()
        );

        $currentOccupancy->load('address.application');
        $previousOccupancy->load('address.application');

        $secondary->occupancies()->save($currentOccupancy->replicate());
        $secondary->occupancies()->save($previousOccupancy->replicate());

        $nonBorrower->occupancies()->save($currentOccupancy->replicate());
        $nonBorrower->occupancies()->save($previousOccupancy->replicate());

        // Incomes
        $primary->incomes()->save(
            $income = Income::factory()->currentPaygEmployment()->create([
                'abn' => '85661663681',
                'employment_contact_person' => 'Abbigail Casper',
                'estimated_term_in_months' => null,
                'job_title' => 'Manager',
                'nature_of_business' => 'Test Business',
            ])
        )->application()->associate($application)->save();

        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => $streetType,
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])->incomes()->save($income);

        $primary->incomes()->save(
            $income2 = Income::factory()->states([$otherIncomeState])->create([
                'abn' => '85661663681',
                'employment_contact_person' => 'Abbigail Casper',
                'employment_job_status' => 'Full-Time',
                'gross_annual_income' => 12123,
                'job_title' => 'Manager',
                'start_date' => '2018-01-01',
                'end_date' => null,
                'estimated_term_in_months' => null,
                'nature_of_business' => 'Test Business',
            ])
        )->application()->associate($application)->save();

        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => $streetType,
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])->incomes()->save($income2);

        $primary->incomes()->save(
            $income3 = Income::factory()->currentPaygEmployment()->create([
                'abn' => '85661663681',
                'employment_contact_person' => 'Abbigail Casper',
                'estimated_term_in_months' => null,
                'income_situation' => IncomeSituation::previous()->value,
                'gross_annual_income' => 50300,
                'job_title' => 'Manager',
                'start_date' => '2012-01-01',
                'end_date' => '2012-12-31',
                'nature_of_business' => 'Test Business',
            ])
        )->application()->associate($application)->save();

        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => $streetType,
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])->incomes()->save($income3);

        $secondary->incomes()->save(
            $income4 = Income::factory()->currentPaygEmployment()->create([
                'abn' => '85661663681',
                'employment_contact_person' => 'Abbigail Casper',
                'job_title' => 'Manager',
                'estimated_term_in_months' => null,
                'start_date' => '2018-02-21',
            ])
        )->application()->associate($application)->save();

        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => $streetType,
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])->incomes()->save($income4);

        $secondary->incomes()->save(
            $income5 = Income::factory()->previousPaygEmployment()->create([
                'abn' => '85661663681',
                'employment_contact_person' => 'Abbigail Casper',
                'estimated_term_in_months' => null,
                'gross_annual_income' => 50300,
                'job_title' => 'Manager',
                'start_date' => '2012-01-01',
                'end_date' => '2012-12-31',
                'nature_of_business' => 'Test Business',
            ])
        )->application()->associate($application)->save();

        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => $streetType,
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])->incomes()->save($income5);

        $nonBorrower->incomes()->save(
            $income6 = Income::factory()->currentPaygEmployment()->create([
                'abn' => '85661663681',
                'employment_contact_person' => 'Abbigail Casper',
                'job_title' => 'Manager',
                'estimated_term_in_months' => null,
                'start_date' => '2018-02-21',
            ])
        )->application()->associate($application)->save();

        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => $streetType,
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])->incomes()->save($income6);

        $nonBorrower->incomes()->save(
            $income7 = Income::factory()->previousPaygEmployment()->create([
                'abn' => '85661663681',
                'employment_contact_person' => 'Abbigail Casper',
                'estimated_term_in_months' => null,
                'gross_annual_income' => 50300,
                'job_title' => 'Manager',
                'start_date' => '2012-01-01',
                'end_date' => '2012-12-31',
                'nature_of_business' => 'Test Business',
            ])
        )->application()->associate($application)->save();

        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => $streetType,
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])->incomes()->save($income7);

        // Expenses
        $expense1 = $primary->expenses()->save(
            Expense::factory()->livingExpenses()->create([
                'lender' => [
                    'macquarie' => [
                        'householdReason' => HouseholdReason::livingWithFamily(),
                    ],
                ],
            ])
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
                'financial_institution' => 'AMP',
                'end_date' => '2001-12-01',
            ])
        );
        $liability2 = $primary->liabilities()->save(
            Liability::factory()->mortgageOwner()->create([
                'financial_institution' => 'AMP',
                'end_date' => '2001-12-01',
            ])
        );
        $liability1->expenses()->save($expense2);
        $liability2->expenses()->save($expense5);

        $secondary->liabilities()->save($liability2);

        // Assets
        $asset1 = $primary->assets()->save(
            Asset::factory()->investmentProperty()->create()
        );
        $asset1->liabilities()->attach($liability1);
        $asset1->save();

        $primary->assets()->save(
            Asset::factory()->personalAccount()->create()
        );
        $asset3 = $primary->assets()->save(
            Asset::factory()->ownerOccupied()->create()
        );
        $asset3->liabilities()->attach($liability2);
        $asset3->save();

        $secondary->assets()->save($asset3);
        // Parts
        $part = $application->parts()->save(
            Part::factory()->consumerIndividual()->make()
        );
        $part->parent()->associate($loan);
        $part->child()->associate($primary);
        $part->save();

        $part2 = $application->parts()->save(
            Part::factory()->individualPriority2()->make()
        );
        $part2->parent()->associate($loan);
        $part2->child()->associate($secondary);
        $part2->save();

        // Reference
        $application->references()->save(
            Reference::factory()->accountant()->create()
        );

        // Reference
        $application->references()->save(
            Reference::factory()->landlord()->create()
        );

        Service::$routeName = 'calculate';
        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    }
}
