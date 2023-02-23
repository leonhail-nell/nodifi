<?php

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Connector;
use App\Models\Application\Expense;
use App\Models\Application\Income;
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
use App\Nodifi\Enum\Values\Lookups\Wisr\Industry;
use App\Nodifi\Enum\Values\Lookups\Wisr\Occupation;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SubmittableApplicationsTestSeeder extends Seeder
{
    public const APPLICATION_UNSECURED_PLENTI = '8a96dbf7-0b21-41c3-a51f-233d6c6f4802';

    public const APPLICATION_SECURED_PLENTI = '62553a2f-a5e7-4fa2-81e5-1c9372e6bbf4';

    public const APPLICATION_UNSECURED_SOCIETY_ONE = '49cadf1d-cf58-41cf-8b12-b2ff2d734bc2';

    public const APPLICATION_SECURED_SOCIETY_ONE = '0eab950b-0393-4385-9f6a-f978c3a50368';

    public const APPLICATION_UNSECURED_NOW_FINANCE = '4c31dfd9-4347-479a-9faa-d367fc731765';

    public const APPLICATION_SECURED_WISR = '804808be-ced7-4fdb-b7f8-c8ceb6466e55';

    public const APPLICATION_UNSECURED_WISR = 'eda3cd0f-bfed-4ee0-94bb-2e0d848342c6';

    public function run()
    {
        $this->call(TermSeeder::class);

        $user = User::firstWhere('username', 'testing.admin');

        factory(Connector::class)->states(['active', 'plenti-personal'])->create([
            'owner_user_id' => $user->id,
        ]);

        factory(Connector::class)->states(['active', 'plenti-asset'])->create([
            'owner_user_id' => $user->id,
        ]);

        factory(Connector::class)->states(['active', 'society-one-uat'])->create([
            'owner_user_id' => $user->id,
        ]);

        factory(Connector::class)->states(['active', 'now-finance'])->create([
            'owner_user_id' => $user->id,
        ]);

        factory(Connector::class)->states(['active', 'wisr-personal'])->create([
            'owner_user_id' => $user->id,
        ]);

        factory(Connector::class)->states(['active', 'wisr-auto'])->create([
            'owner_user_id' => $user->id,
        ]);

        $this->seedApplication($user, static::APPLICATION_UNSECURED_PLENTI, 'api-personal-plenti');
        $this->seedApplication($user, static::APPLICATION_SECURED_PLENTI, 'nod-asset-plenti', LoanType::assetFinance());
        $this->seedApplication($user, static::APPLICATION_UNSECURED_SOCIETY_ONE, 'api-personal-society-one');
        $this->seedApplication($user, static::APPLICATION_SECURED_SOCIETY_ONE, 'api-personal-society-one', LoanType::assetFinance());
        $this->seedApplication($user, static::APPLICATION_UNSECURED_NOW_FINANCE, 'api-personal-now-finance');
        $this->seedApplication($user, static::APPLICATION_SECURED_WISR, 'nod-asset-wisr-auto', LoanType::assetFinance());
        $this->seedApplication($user, static::APPLICATION_UNSECURED_WISR, 'nod-personal-wisr');
    }

    private function seedApplication(
        User $user,
        string $guid,
        string $lenderSlug,
        ?LoanType $loanType = null
    ): void {
        $loanType ??= LoanType::unsecured();

        $loanReason = 'Travel';
        $streetType = 'Pl';
        $loanAmount = 20000;
        $firstName = 'Frank';
        $lastName = 'Thorn';
        $email = 'johnsmith@emailaddress.com';
        $otherIncomeState = 'secondary-payg-employment';

        // Application
        /** @var \App\Models\Application\Application */
        $application = factory(Application::class)->states([
            'with-commitments',
            'with-flowStatuses',
        ])->create([
            'guid' => $guid,
            'owner_user_id' => $user->id,
        ]);

        if (in_array($lenderSlug, ['nod-personal-wisr', 'nod-asset-wisr-auto'])) {
            $firstNames = ['Diamond', 'Platinum', 'Gold', 'Silver', 'Bronze'];

            $loanReason = 'Motor or Leisure Vehicle';
            $streetType = 'Place';
            $loanAmount = 30000; //  Used for credit checks in Wisr uat API
            $firstName = $firstNames[array_rand($firstNames)]; //  Used for credit checks in Wisr uat API
            $lastName = 'Accept'; //  Used for credit checks in Wisr uat API
            $email = 'api.test@wisr.com.au'; //  Used for credit checks in Wisr uat API
            $otherIncomeState = 'secondary-self-employed';
        }

        // Loans
        $loan = $application->loan()->save(
            factory(Loan::class)->state('consumer-individual')->create([
                'selected_lender_quote_algorithm_slug' => $lenderSlug,
                'loan_type' => (string) $loanType,
                'bank_account_number' => '263692563',
                'requested_broker_fee' => 1100.50,
                'bank_bsb_number' => '085436',
                'customer_discount_rate' => 65,
                'personal_loan_reason' => $loanReason,
                'sale_type' => 'Private Sale',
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
            ])
        );

        // Purchases
        $application->purchases()->save(
            factory(Purchase::class)->state('motor-vehicle')->make()
        );

        // People
        $primary = $application->people()->save(
            factory(Person::class)->states([
                'consumer-individual',
                'primary-person',
            ])->create([
                'first_name' => $firstName, //  Used for credit checks in Society One uat API
                'last_name' => $lastName, //  Used for credit checks in Society One uat API
                'date_of_birth' => Carbon::parse('1983-10-11'), //  Used for credit checks in Society One uat API
                'drivers_licence_number' => '4444DL', //  Used for credit checks in Society One uat API
                'middle_name' => 'FFFPPPFFFPFP RSONE', // Used for credit checks in the Plenti uat API.
                'email' => $email, // Used for credit checks in the Wisr uat API.
                'lender_plenti_residency' => 'auPermanentResident',
                'drivers_licence_card_number' => '7410515',
                'medicare_colour_of_card' => MedicareColourOfCard::green(),
                'medicare_position_on_card' => 1,
                'medicare_expiry' => Carbon::now()->addYears(3),
                'drivers_licence_expiry' => Carbon::now()->addYears(3),
            ])
        );
        /** @var \App\Models\Application\Person */
        $secondary = $application->people()->save(
            factory(Person::class)->states([
                'consumer-individual',
                'secondary-person',
            ])->create([
                'kind_id' => '3-6',
                'middle_name' => 'FFFPPPFFFPFP RSONE', // Used for credit checks in the Plenti uat API.
                'lender_plenti_residency' => 'onVisa',
                'medicare_colour_of_card' => MedicareColourOfCard::blue(),
            ])
        );

        // Occupancies
        $currentOccupancy = $primary->occupancies()->save(
            factory(Occupancy::class)->states([
                'owner-occupied',
                'current',
            ])->create([
                'start_date' => Carbon::parse('2022-01-01'),
            ])
        );
        $previousOccupancy = $primary->occupancies()->save(
            factory(Occupancy::class)->states([
                'owner-occupied',
                'previous',
            ])->create([
                'start_date' => Carbon::parse('2013-01-01'),
                'end_date' => Carbon::parse('2020-03-01'),
            ])
        );

        // Addresses
        $currentAddress = $application->addresses()->save(
            factory(Address::class)->create([
                'street_number' => '18', //  Used for credit checks in Society One uat API
                'street_name' => 'Henty', //  Used for credit checks in Society One uat API
                'street_type' => $streetType, //  Used for credit checks in Society One uat API
                'suburb' => 'Bonnyrigg', //  Used for credit checks in Society One uat API
                'state' => 'New South Wales', //  Used for credit checks in Society One uat API
                'postcode' => '2177',
                'country' => 'Australia',
            ])
        );
        $currentAddress->occupancies()->save($currentOccupancy);
        $previousAddress = $application->addresses()->save(
            factory(Address::class)->create([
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
            factory(Income::class)->states(['current-payg-employment'])->create([
                'lender_society_one_occupation' => 'Manager',
                'lender_wisr_occupation' => Occupation::professional(),
                'lender_wisr_industry' => Industry::technology(),
            ])
        );
        $primary->incomes()->save(
            factory(Income::class)->states([$otherIncomeState])->create([
                'employment_job_status' => 'Full-Time',
                'gross_annual_income' => 12123,
                'lender_wisr_occupation' => Occupation::professional(),
                'lender_wisr_industry' => Industry::technology(),
                'start_date' => '2018-01-01',
                'end_date' => null,
            ])
        );
        $primary->incomes()->save(
            factory(Income::class)->states(['current-payg-employment'])->create([
                'income_situation' => IncomeSituation::previous()->value,
                'gross_annual_income' => 50300,
                'start_date' => '2012-01-01',
                'end_date' => '2012-12-31',
                'lender_wisr_occupation' => Occupation::professional(),
                'lender_wisr_industry' => Industry::technology(),
            ])
        );
        $secondary->incomes()->save(
            factory(Income::class)->states(['current-payg-employment'])->create([
                'start_date' => '2018-02-21',
                'lender_wisr_occupation' => Occupation::professional(),
                'lender_wisr_industry' => Industry::technology(),
            ])
        );

        // Expenses
        $expense1 = $primary->expenses()->save(
            factory(Expense::class)->states(['living-expenses'])->create()
        );
        $expense2 = $primary->expenses()->save(
            factory(Expense::class)->states(['mortgage-investment'])->create()
        );
        $expense3 = $primary->expenses()->save(
            factory(Expense::class)->states(['fuel-card'])->create()
        );
        $expense4 = $primary->expenses()->save(
            factory(Expense::class)->states(['renter-agent'])->create()
        );
        $expense5 = $primary->expenses()->save(
            factory(Expense::class)->states(['mortgage-owner'])->create()
        );
        $expense6 = $secondary->expenses()->save(
            factory(Expense::class)->states(['living-expenses'])->create()
        );
        $application->expenses()->save($expense1);
        $application->expenses()->save($expense2);
        $application->expenses()->save($expense3);
        $application->expenses()->save($expense4);
        $application->expenses()->save($expense5);
        $application->expenses()->save($expense6);

        // Liabilities
        $liability1 = $primary->liabilities()->save(
            factory(Liability::class)->states(['mortgage-investment'])->create([
                'interest_rate' => 3.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'Afterpay',
            ])
        );
        $liability2 = $primary->liabilities()->save(
            factory(Liability::class)->states(['credit-card'])->create([
                'interest_rate' => 5,
                'to_be_paid_out' => 'No',
                'financial_institution' => 'Latitude',
            ])
        );
        $liability3 = $primary->liabilities()->save(
            factory(Liability::class)->states(['mortgage-owner'])->create()
        );
        $liability1->expenses()->save($expense1);
        $liability2->expenses()->save($expense2);
        $liability3->expenses()->save($expense5);

        $secondary->liabilities()->save($liability3);

        // Assets
        $asset1 = $primary->assets()->save(
            factory(Asset::class)->states(['investment-property'])->create()
        );
        $asset1->liabilities()->attach($liability1);
        $asset1->save();
        $asset2 = $primary->assets()->save(
            factory(Asset::class)->states(['investment-property'])->create()
        );
        $asset2->liabilities()->attach($liability1);
        $asset2->save();
        $primary->assets()->save(
            factory(Asset::class)->states(['personal-account'])->create()
        );
        $asset3 = $primary->assets()->save(
            factory(Asset::class)->states(['owner-occupied'])->create()
        );
        $asset3->liabilities()->attach($liability3);
        $asset3->save();

        $secondary->assets()->save($asset3);

        // Businesses
        $application->businesses()->save(
            factory(Business::class)->create()
        );
        $application->businesses()->save(
            factory(Business::class)->create()
        );
        $application->businesses()->save(
            factory(Business::class)->create()
        );
        $primaryBusiness = $application->businesses()->save(
            factory(Business::class)->create([
                'kind_id' => KindsBusiness::company()->value,
            ])
        );

        // Business Incomes
        $primaryBusiness->incomes()->save(
            factory(Income::class)->create([
                'kind_id' => KindsIncome::businessIncome()->value,
                'income_situation' => IncomeSituation::previous()->value,
                'start_date' => '2012-01-01',
                'end_date' => '2012-12-31',
            ])
        );
        $primaryBusiness->incomes()->save(
            factory(Income::class)->states(['current-payg-employment'])->create([
                'kind_id' => KindsIncome::businessIncome()->value,
                'income_situation' => IncomeSituation::current()->value,
                'start_date' => '2018-01-01',
                'end_date' => null,
                'gross_annual_income' => 100000,
            ])
        );
        $primaryBusiness->incomes()->save(
            factory(Income::class)->create([
                'kind_id' => KindsIncome::businessIncome()->value,
                'income_situation' => IncomeSituation::current()->value,
                'start_date' => '2019-01-01',
                'end_date' => null,
                'gross_annual_income' => 200000,
            ])
        );

        // Parts
        $part = $application->parts()->save(
            factory(Part::class)->state('consumer-individual')->make()
        );
        $part->parent()->associate($loan);
        $part->child()->associate($primary);
        $part->save();

        $part2 = $application->parts()->save(
            factory(Part::class)->state('individual-priority-1')->make()
        );
        $part2->parent()->associate($application);
        $part2->child()->associate($primaryBusiness);
        $part2->save();

        Service::$routeName = 'calculate';
        (new CalculateService([
            'data' => [
                'application-id' => $application->id,
            ],
        ], false))->run();
    }
}
