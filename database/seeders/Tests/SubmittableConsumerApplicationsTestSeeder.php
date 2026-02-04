<?php

namespace Database\Seeders\Tests;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceClass;
use App\Lenders\Integrations\FinanceOne\Enum\ProductType;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BeneficiaryType;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\HouseholdReason;
use App\Lenders\Integrations\Macquarie\Enum\LicenceType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Lenders\Integrations\MoneyPlace\Enum\CreditCardPayment;
use App\Lenders\Integrations\MoneyPlace\Enum\Industry as MoneyPlaceIndustry;
use App\Lenders\Integrations\MoneyPlace\Enum\PersonalLoanPayment;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Connector;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Liability;
use App\Models\Application\LivingExpense;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds\Business as KindsBusiness;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Kinds\Income as KindsIncome;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\Lookups\Wisr\Industry;
use App\Nodifi\Enum\Values\Lookups\Wisr\Occupation;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\User;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\Concerns\InteractsWithTime;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

abstract class SubmittableConsumerApplicationsTestSeeder extends Seeder
{
    use InteractsWithTime;

    public const APPLICATION_UNSECURED_PLENTI = '8a96dbf7-0b21-41c3-a51f-233d6c6f4802';

    public const APPLICATION_SECURED_PLENTI = '62553a2f-a5e7-4fa2-81e5-1c9372e6bbf4';

    public const APPLICATION_UNSECURED_SOCIETY_ONE = '49cadf1d-cf58-41cf-8b12-b2ff2d734bc2';

    public const APPLICATION_UNSECURED_NOW_FINANCE = '4c31dfd9-4347-479a-9faa-d367fc731765';

    public const APPLICATION_SECURED_WISR = '804808be-ced7-4fdb-b7f8-c8ceb6466e55';

    public const APPLICATION_UNSECURED_WISR = 'eda3cd0f-bfed-4ee0-94bb-2e0d848342c6';

    public const APPLICATION_SECURED_PEPPER = '88d67be1-f4d8-4ae5-bd79-164516520a71';

    public const APPLICATION_SECURED_MONEY_3 = '65a1ebf3-f31a-46f0-89da-f86609101a65';

    public const APPLICATION_SECURED_FINANCE_ONE = '8c938f57-dec4-45bc-a3db-df2dfc7c091e';

    public const APPLICATION_UNSECURED_MONEY_PLACE = 'c04be438-0176-4da2-86be-14328c4afc0c';

    public const APPLICATION_SECURED_MACQUARIE = '611e264a-8966-4524-94dd-6df3f585b304';

    protected User $user;

    public function run(): void
    {
        $this->call(TermSeeder::class);

        $this->user = User::firstWhere('username', 'testing.admin');

        $this->setupLenderConnectors();
    }

    protected function seedApplication(
        string $guid,
        string $lenderSlug,
        LenderSlug $lender,
        ?LoanType $loanType = null,
    ): void {
        // Advance time slightly on each call to avoid snowflake collisions
        $this->travel(1)->second();

        $loanType ??= LoanType::unsecured();

        $loanReason = 'Travel';
        $streetType = 'St';
        $loanAmount = 20000;
        $firstName = 'Kenneth';
        $lastName = 'Change';
        $email = 'johnsmith@emailaddress.com';
        $otherIncomeState = 'secondaryPaygEmployment';
        $otherPhone = '0413688492';
        $saleType = 'Private Sale';
        $driversLicenceNumber = 'DT5566889';
        $address = [
            'street_number' => '111',
            'street_name' => 'Haydn',
            'street_type' => 'Road',
            'suburb' => 'Payneham South',
            'state' => 'South Australia',
            'postcode' => '5070',
            'country' => 'Australia',
        ];
        $netMonthlyAmount = 119442.0;
        $employmentContactPhone = '1300989493';
        $dateOfBirth = '1945-03-22';
        $abn = '89105230019';
        $primaryMaritalStatus = MaritalStatus::single();
        $secondaryMaritalStatus = null;

        // Application
        /** @var \App\Models\Application\Application */
        $application = Application::factory()
            ->withCommitments()
            ->withFlowStatuses()
            ->withActiveLenderSubmission($lender)
            ->createQuietly([
                'guid' => $guid,
                'owner_user_id' => $this->user->id,
                'status' => ApplicationStatus::new(),
                'stage' => ApplicationStage::new(),
                'lender' => [
                    'moneyPlace' => [
                        'bankStatementsDocId' => '111111111',
                    ],
                ],
            ]);

        // User
        $this->user->update([
            'first_name' => 'Testing',
            'last_name' => 'Admin',
        ]);

        if (in_array($lenderSlug, ['nod-personal-wisr', 'nod-asset-wisr-auto', 'api-finance-one'])) {
            $firstNames = ['Diamond', 'Platinum', 'Gold', 'Silver'];

            $loanReason = 'Motor or Leisure Vehicle';
            $streetType = 'Place';
            $loanAmount = 30000; //  Used for credit checks in Wisr uat API
            $firstName = $firstNames[array_rand($firstNames)]; //  Used for credit checks in Wisr uat API
            $lastName = 'Accept'; //  Used for credit checks in Wisr uat API
            $email = 'api.test@wisr.com.au'; //  Used for credit checks in Wisr uat API
            $otherIncomeState = 'secondarySelfEmployed';
            $saleType = 'Dealer';
            $primaryMaritalStatus = MaritalStatus::deFacto();
            $secondaryMaritalStatus = MaritalStatus::deFacto();
        }

        if ($lenderSlug == 'api-finance-one') {
            $dateOfBirth = '1990-11-10';
            $abn = '36632527318';
            $purchasePrice = 55000;
        }

        if ($lenderSlug == 'nod-asset-pepper-consumer') {
            $streetType = 'Place';
            $otherPhone = '0233688492';
            $saleType = 'Dealer';
            $primaryMaritalStatus = MaritalStatus::deFacto();
            $secondaryMaritalStatus = MaritalStatus::deFacto();
        }

        if ($lenderSlug == 'api-personal-plenti') {
            $purchasePrice = 45000;
        }

        // As MoneyPlace only allow a person to get one estimate every 30 days,
        // we must be a little more creative with how we create applications.
        if ($lenderSlug == 'api-money-place') {
            $firstName = fake()->firstName();
            $lastName = Str::password(10, numbers: false, symbols: false); // easiest way to generate 10 random letters
            $streetType = 'Place';
            $driversLicenceNumber = 'MP0001';
            $email = vsprintf('%s.%s@nodifi.com.au', [
                Str::of($firstName)->replace(' ', '.')->lower()->toString(),
                Str::of($lastName)->lower()->toString(),
            ]);
            $address = [
                'street_number' => '10',
                'street_name' => 'Bourke',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'Victoria',
                'postcode' => '3000',
                'country' => 'Australia',
            ];
            $netMonthlyAmount = 50000;
            $employmentContactPhone = '0284371494';
        }

        $incomeStartDate = '2016-08-01';
        $incomePrevStartDate = '2012-01-01';

        if ($lenderSlug == 'api-personal-plenti' || $lenderSlug == 'nod-asset-plenti') {
            $incomeStartDate = '2023-02-01';
            $incomePrevStartDate = '2012-03-01';
        }

        if (in_array($lenderSlug, ['nod-asset-macquarie', 'api-secured-money-3'])) {
            $primaryMaritalStatus = MaritalStatus::deFacto();
            $secondaryMaritalStatus = MaritalStatus::deFacto();
        }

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
                'lender_plenti_customer_reason' => 'PlannedUpgradeOfVehicle',
                'lender_plenti_customer_reason_explanation' => 'I have explained the reason.',
                'lender_plenti_customer_paid_method_when_loan_due' => 'Refinance',
                'lender_pepper_risk_tier' => 'A',
                'lender' => [
                    'financeOne' => [
                        'productType' => ProductType::conSGol(),
                    ],
                    'moneyPlace' => [
                        'term' => 3,
                    ],
                ],
            ])
        );

        // Purchases
        $application->purchases()->save(
            Purchase::factory()->motorVehicle()->make([
                'trade_in_description' => 'trade in description',
                'description' => 'purchase description',
                'vendor_name' => 'possimus',
                'vendor_email' => 'vhoppe@yahoo.com',
                'body_type' => 'SUV',
                'fuel_type' => 'Gasoline',
                'transmission' => 'Automatic',
                'vendor_phone' => '0484371494',
                'purchase_price' => $purchasePrice ?? 88296,
                'lender' => [
                    'macquarie' => [
                        'assetSubtype' => (string) AssetSubtype::motovCarsOtherCarsAu(),
                        'bodyType' => (string) BodyType::bus(),
                        'lvrBand' => (string) LvrBand::bandA(),
                    ],
                ],
            ])
        );

        // People
        $primary = $application->people()->save(
            Person::factory()->consumerIndividual()->primaryPerson()->create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'date_of_birth' => Date::parse($dateOfBirth), //  Used for credit checks in Society One UAT API
                'drivers_licence_number' => $driversLicenceNumber, //  Used for credit checks in Society One UAT API
                'middle_name' => 'FFFPPPFFFPFP RSONE', // Used for credit checks in the Plenti uat API.
                'email' => $email,
                'marital_status' => $primaryMaritalStatus?->value,
                'lender_plenti_residency' => 'auPermanentResident',
                'drivers_licence_card_number' => '7410515',
                'medicare_colour_of_card' => MedicareColourOfCard::green(),
                'medicare_position_on_card' => 1,
                'medicare_expiry' => Date::now()->addYears(3),
                'drivers_licence_expiry' => Date::now()->addYears(3),
                'bankruptcy_declared_date' => Date::now()->subYears(3),
                'other_phone' => $otherPhone,
                'lender_pepper_purpose' => 'Purchase the asset',
                'lender_pepper_term_suit' => 'Want the maximum amount of time with the minimum repayment',
                'lender_pepper_term_suit_details' => 'Test Details',
                'lender_pepper_foreseeable_change' => 1,
                'lender_pepper_loan_looking_for' => ['Competitive Interest Rate', 'Service', 'Broker Recommendation'],
                'lender_pepper_change_expected' => 'Extended unpaid leave (e.g. study or parental leave)',
                'lender_pepper_loan_repayment_after_change' => 'foreseeable Changes details',
                'lender_pepper_increase_loan_amount' => 1,
                'lender_pepper_is_balloon_payment' => 1,
                'lender_pepper_balloon_payment' => 'Payout',
                'lender_pepper_reduced_payment' => 'Reduced Repayments',
                'lender_pepper_detailed_reason_for_refinance' => 'Details of refinancing',
                'lender_pepper_is_planning_to_retire' => 1,
                'lender_pepper_response' => 'Other',
                'lender_pepper_details' => 'Repayment details after retirement',
                'lender_pepper_residency' => 'Citizen',
                'lender_pepper_relationship' => 'Spouse',
                'lender' => [
                    'macquarie' => [
                        'otherHasCircumstancesChanging' => (string) YesNo::yes(),
                        'driversLicenceType' => (string) LicenceType::full(),
                        'beneficiaryType' => (string) BeneficiaryType::class(),
                        'name' => $firstName.' '.$lastName,
                    ],
                    'financeOne' => [
                        'driversLicenceSpecialRestrictionDetails' => 'A brief detail',
                        'driversLicenceHasSpecialRestriction' => false,
                        'driversLicenceClass' => LicenceClass::personalWatercraft(),
                        'driversLicenceType' => LicenceType::learner(),
                        'otherHasCircumstancesChanging' => false,
                        'otherChangeInformation' => 'Sample details',
                        'creditHistory' => 'A brief history',
                        'isExistingClient' => false,
                    ],
                ],
            ])
        );

        /** @var \App\Models\Application\Person */
        $secondary = $application->people()->save(
            Person::factory()->consumerIndividual()->secondaryPerson()->create([
                'kind_id' => '3-6',
                'middle_name' => 'FFFPPPFFFPFP RSONE', // Used for credit checks in the Plenti uat API.
                'lender_plenti_residency' => 'onVisa',
                'medicare_colour_of_card' => MedicareColourOfCard::blue(),
                'bankruptcy_declared_date' => Date::now()->subYears(3),
                'marital_status' => $secondaryMaritalStatus?->value,
                'other_phone' => $otherPhone,
                'mobile_phone' => '0413688491',
                'lender_pepper_purpose' => 'Purchase the asset',
                'lender_pepper_term_suit' => 'Want the maximum amount of time with the minimum repayment',
                'lender_pepper_term_suit_details' => 'Test Details',
                'lender_pepper_foreseeable_change' => 1,
                'lender_pepper_loan_looking_for' => ['Competitive Interest Rate', 'Service', 'Broker Recommendation'],
                'lender_pepper_change_expected' => 'Extended unpaid leave (e.g. study or parental leave)',
                'lender_pepper_loan_repayment_after_change' => 'foreseeable Changes details',
                'lender_pepper_increase_loan_amount' => 1,
                'lender_pepper_is_balloon_payment' => 1,
                'lender_pepper_balloon_payment' => 'Payout',
                'lender_pepper_reduced_payment' => 'Reduced Repayments',
                'lender_pepper_detailed_reason_for_refinance' => 'Details of refinancing',
                'lender_pepper_is_planning_to_retire' => 1,
                'lender_pepper_response' => 'Other',
                'lender_pepper_details' => 'Repayment details after retirement',
                'lender_pepper_residency' => 'Citizen',
                'lender_pepper_relationship' => 'Spouse',
                'lender' => [
                    'macquarie' => [
                        'otherHasCircumstancesChanging' => (string) YesNo::yes(),
                        'driversLicenceType' => (string) LicenceType::full(),
                        'beneficiaryType' => (string) BeneficiaryType::class(),
                        'name' => $firstName.' '.$lastName,
                    ],
                    'financeOne' => [
                        'driversLicenceSpecialRestrictionDetails' => 'A brief detail',
                        'driversLicenceHasSpecialRestriction' => false,
                        'driversLicenceClass' => LicenceClass::personalWatercraft(),
                        'driversLicenceType' => LicenceType::learner(),
                        'otherHasCircumstancesChanging' => false,
                        'otherChangeInformation' => 'Sample details',
                        'creditHistory' => 'A brief history',
                        'isExistingClient' => false,
                    ],
                ],
            ])
        );

        // Occupancies
        $currentOccupancy = $primary->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2022-01-01'),
            ])
        );

        $currentOccupancy->application()->associate($application);

        $previousOccupancy = $primary->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->previous()->create([
                'start_date' => Date::parse('2013-01-01'),
                'end_date' => Date::parse('2020-03-01'),
            ])
        );

        $previousOccupancy->application()->associate($application);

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
            Address::factory()->create($address)
        );
        $previousAddress->occupancies()->save($previousOccupancy);

        $currentOccupancy->load('address.application');
        $previousOccupancy->load('address.application');

        $secondary->occupancies()->save($currentOccupancy->replicate());
        $secondary->occupancies()->save($previousOccupancy->replicate());
        // Incomes
        $primary->incomes()->save(
            $income1 = Income::factory()->currentPaygEmployment()->create([
                'overtime_pay_monthly_net' => 100,
                'bonus_monthly_net' => 100,
                'commission_monthly_net' => 100,
                'work_allowance_net_monthly' => 100,
                'abn' => '89105230019',
                'employment_contact_person' => 'Abbigail Casper',
                'contact_person_direct_mobile' => '9958757696',
                'job_title' => 'Developer',
                'employment_on_probation' => 'No',
                'employment_contact_phone' => $employmentContactPhone,
                'estimated_term_in_months' => null,
                'net_income' => 56200,
                'net_monthly_amount' => $netMonthlyAmount,
                'lender_society_one_occupation' => 'Manager',
                'lender_wisr_occupation' => Occupation::professional(),
                'lender_wisr_industry' => Industry::technology(),
                'lender_pepper_industry' => 'ACCOMMODATION AND FOOD SERVICES',
                'lender_pepper_occupation' => 'Local Government Legislator',
                'lender' => [
                    'moneyPlace' => [
                        'covidWfh' => false,
                        'primaryPermanent' => true,
                        'primaryHours' => true,
                        'primaryIndustry' => MoneyPlaceIndustry::accounting(),
                    ],
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
                'start_date' => $incomeStartDate,
            ])
        )->application()->associate($application)->save();

        $currentAddress->incomes()->save($income1);

        $primary->incomes()->save(
            $income4 = Income::factory()->states([$otherIncomeState])->create([
                'overtime_pay_monthly_net' => 100,
                'bonus_monthly_net' => 100,
                'commission_monthly_net' => 100,
                'work_allowance_net_monthly' => 100,
                'abn' => $abn, // finance one wants a valid abn number
                'employment_contact_person' => 'Abbigail Casper',
                'contact_person_direct_mobile' => '9958757696',
                'job_title' => 'Developer',
                'employment_job_status' => 'Full-Time',
                'employment_on_probation' => 'No',
                'gross_annual_income' => 12123,
                'lender_wisr_occupation' => Occupation::professional(),
                'lender_wisr_industry' => Industry::technology(),
                'lender_pepper_industry' => 'ACCOMMODATION AND FOOD SERVICES',
                'lender_pepper_occupation' => 'Local Government Legislator',
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
                'start_date' => '2018-01-01',
                'end_date' => null,
                'estimated_term_in_months' => null,
                'net_income' => 56200,
            ])
        )->application()->associate($application)->save();

        $currentAddress->incomes()->save($income4);

        $primary->incomes()->save(
            $income2 = Income::factory()->states([$otherIncomeState])->create([
                'overtime_pay_monthly_net' => 100,
                'bonus_monthly_net' => 100,
                'commission_monthly_net' => 100,
                'work_allowance_net_monthly' => 100,
                'abn' => '85661663681',
                'employment_contact_person' => 'Abbigail Casper',
                'employment_contact_phone' => $employmentContactPhone,
                'job_title' => 'Developer',
                'contact_person_direct_mobile' => '9958757696',
                'employment_job_status' => 'Full-Time',
                'employment_on_probation' => 'No',
                'estimated_term_in_months' => null,
                'income_situation' => IncomeSituation::previous()->value,
                'gross_annual_income' => 50300,
                'start_date' => $incomePrevStartDate,
                'end_date' => '2012-12-31',
                'lender_wisr_occupation' => Occupation::professional(),
                'lender_wisr_industry' => Industry::technology(),
                'lender_pepper_industry' => 'ACCOMMODATION AND FOOD SERVICES',
                'lender_pepper_occupation' => 'Local Government Legislator',
                'net_income' => 56200,
                'net_monthly_amount' => $netMonthlyAmount,
                'lender' => [
                    'moneyPlace' => [
                        'covidWfh' => false,
                        'primaryPermanent' => true,
                        'primaryHours' => true,
                        'previousIndustry' => MoneyPlaceIndustry::advertisingArtsMedia(),
                    ],
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ])
        )->application()->associate($application)->save();

        $currentAddress->incomes()->save($income2);

        $secondary->incomes()->save(
            $income3 = Income::factory()->currentPaygEmployment()->create([
                'overtime_pay_monthly_net' => 100,
                'bonus_monthly_net' => 100,
                'commission_monthly_net' => 100,
                'work_allowance_net_monthly' => 100,
                'abn' => '89105230019',
                'employment_contact_person' => 'Abbigail Casper',
                'contact_person_direct_mobile' => '9958757696',
                'job_title' => 'Developer',
                'employment_on_probation' => 'No',
                'employment_contact_phone' => $employmentContactPhone,
                'estimated_term_in_months' => null,
                'start_date' => '2018-02-21',
                'income_situation' => IncomeSituation::current()->value,
                'lender_wisr_occupation' => Occupation::professional(),
                'lender_wisr_industry' => Industry::technology(),
                'lender_pepper_industry' => 'ACCOMMODATION AND FOOD SERVICES',
                'lender_pepper_occupation' => 'Local Government Legislator',
                'gross_annual_income' => 50300,
                'net_income' => 56200,
                'net_monthly_amount' => $netMonthlyAmount,
                'lender' => [
                    'money3' => [
                        'industry' => 'Accounting',
                        'occupation' => 'Accountant',
                    ],
                ],
            ])
        )->application()->associate($application)->save();

        $currentAddress->incomes()->save($income3);

        // Expenses
        $expense1 = $primary->expenses()->save(
            Expense::factory()->livingExpenses()->create([
                'lender' => [
                    'macquarie' => [
                        'householdReason' => (string) HouseholdReason::livingWithFamily(),
                    ],
                    'pepper' => [
                        'privateSchoolFees' => 100,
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
            Expense::factory()->livingExpenses()->create([
                'lender' => [
                    'pepper' => [
                        'privateSchoolFees' => 100,
                    ],
                ],
            ])
        );

        if ($this->addNewLivingExpenses($lenderSlug)) {
            $expense1->livingExpenses()->saveMany([
                LivingExpense::factory()->groceriesFoodAndAlcohol()->make(),
                LivingExpense::factory()->motorVehicleMaintenance()->make(),
                LivingExpense::factory()->electricity()->make(),
                LivingExpense::factory()->recreationAndEntertainment()->make(),
                LivingExpense::factory()->phoneAndInternet()->make(),
                LivingExpense::factory()->earlyChildhoodEducation()->make(),
                LivingExpense::factory()->familyMaintenance()->make(),
                LivingExpense::factory()->homeAndContentsInsurance()->make(),
                LivingExpense::factory()->publicSchooling()->make(),
                LivingExpense::factory()->otherGeneralLiving()->make(),
            ]);
        }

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
                'financial_institution' => 'Resimac',
            ])
        );

        $liability2 = $primary->liabilities()->save(
            Liability::factory()->creditCard()->create([
                'interest_rate' => 5,
                'to_be_paid_out' => 'No',
                'financial_institution' => 'Latitude',
                'lender' => [
                    'moneyPlace' => [
                        'creditCardPayments' => CreditCardPayment::ahead(),
                    ],
                ],
            ])
        );

        $liability3 = $primary->liabilities()->save(
            Liability::factory()->mortgageOwner()->create()
        );
        $liability1->expenses()->save($expense1);
        $liability2->expenses()->save($expense2);
        $liability3->expenses()->save($expense5);

        $secondary->liabilities()->save($liability3);

        // For wisr Personal Loans
        if (in_array($lenderSlug, ['nod-personal-wisr', 'nod-asset-wisr-auto'])) {
            $expense = $primary->expenses()->save(
                Expense::factory()->create([
                    'kind_id' => (string) ExpenseKind::unsecuredPersonalLoan(),
                    'payment_frequency' => (string) Frequency::monthly(),
                    'payment_amount' => 5860,
                ])
            );
            $application->expenses()->save($expense);

            $liability = $primary->liabilities()->save(
                Liability::factory()->create([
                    'kind_id' => (string) LiabilityKind::unsecuredPersonalLoan(),
                    'amount_owing' => 10000,
                    'to_be_paid_out' => 'No',
                    'credit_limit' => 12345,
                    'amount_financed' => 54321,
                    'liability_description' => 'This is a test description.',
                    'financial_institution' => 'Resimac',
                    'lender' => [
                        'moneyPlace' => [
                            'personalLoanPayments' => PersonalLoanPayment::ahead(),
                        ],
                    ],
                ])
            );
            $liability->expenses()->save($expense);
        }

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
        $asset3->liabilities()->attach($liability3);
        $asset3->save();
        $application->assets()->save($asset3);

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
                'revenue' => 123.45,
                'start_date' => '2012-01-01',
                'end_date' => '2012-12-31',
            ])
        );
        $primaryBusiness->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'overtime_pay_monthly_net' => 100,
                'bonus_monthly_net' => 100,
                'commission_monthly_net' => 100,
                'work_allowance_net_monthly' => 100,
                'kind_id' => KindsIncome::businessIncome()->value,
                'income_situation' => IncomeSituation::current()->value,
                'revenue' => 678.90,
                'start_date' => '2018-01-01',
                'end_date' => null,
                'gross_annual_income' => 100000,
                'net_monthly_amount' => $netMonthlyAmount,
            ])
        );
        $primaryBusiness->incomes()->save(
            Income::factory()->create([
                'kind_id' => KindsIncome::businessIncome()->value,
                'income_situation' => IncomeSituation::current()->value,
                'revenue' => 111.11,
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

        // for finance one application
        if ($lenderSlug == 'api-finance-one') {
            // Reference
            $application->references()->save(
                Reference::factory()->accountant()->create()
            );

            $application->references()->save(
                Reference::factory()->landlord()->create()
            );
        }

        Service::$routeName = 'calculate';
        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    }

    private function setupLenderConnectors()
    {
        Connector::factory()->active()->plentiUnsecured()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->plentiSecured()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->societyOne()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->nowFinance()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->wisr()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->pepperConsumer()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->pepperCommercial()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->moneyPlace()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->money3()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->financeOne()->create([
            'owner_user_id' => $this->user->id,
        ]);

        Connector::factory()->active()->macquarie()->create([
            'owner_user_id' => $this->user->id,
        ]);
    }

    private function addNewLivingExpenses(string $lenderSlug): bool
    {
        return in_array($lenderSlug, [
            'api-money-place',
            'api-finance-one',
            'api-personal-society-one',
            'nod-asset-wisr-auto',
            'nod-personal-wisr',
            'api-personal-plenti',
            'nod-asset-plenti',
            'api-secured-money-3',
        ], true);
    }
}
