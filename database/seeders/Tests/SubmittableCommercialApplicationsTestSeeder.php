<?php

namespace Database\Seeders\Tests;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceClass;
use App\Lenders\Integrations\FinanceOne\Enum\ProductType;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\CreditOption;
use App\Lenders\Integrations\Macquarie\Enum\LicenceType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Connector;
use App\Models\Application\Income;
use App\Models\Application\Lender;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\SaleType;
use App\User;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class SubmittableCommercialApplicationsTestSeeder extends Seeder
{
    public const APPLICATION_SECURED_PEPPER = '855ccc8a-64df-443e-878f-7d86662286a6';

    public const APPLICATION_SECURED_FINANCE_ONE = '121bbfea-eea0-416a-b913-871a695227a3';

    public const APPLICATION_SECURED_MACQUARIE = 'b596b4a4-e983-4e1d-a471-f6fada0bc575';

    public function run(): void
    {
        $this->call(TermSeeder::class);

        $user = User::firstWhere('username', 'testing.admin');

        $this->setupLenderConnectors($user);

        $this->seedApplication($user, static::APPLICATION_SECURED_PEPPER, LenderSlug::Pepper, LoanType::assetFinance());
        $this->seedApplication($user, static::APPLICATION_SECURED_FINANCE_ONE, LenderSlug::FinanceOne, LoanType::assetFinance());
        $this->seedApplication($user, static::APPLICATION_SECURED_MACQUARIE, LenderSlug::Macquarie, LoanType::assetFinance());
    }

    private function seedApplication(
        User $user,
        string $guid,
        LenderSlug $lenderSlug,
        ?LoanType $loanType = null
    ): void {
        $loanType ??= LoanType::assetFinance();
        $purchasePrice = 88296;
        $dateOfBirth = '1945-03-22';
        $abn = '41581139213';

        // Application
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetLender()->withCommitments()->withFlowStatuses()->create([
            'guid' => $guid,
            'owner_user_id' => $user->id,
        ]);

        if ($lenderSlug->value == 'api-asset-finance-one') {
            $dateOfBirth = '1990-11-10';
            $abn = '85661663681';
            $purchasePrice = 25000;
        }

        // Loans
        $loan = $application->loan()->save(
            Loan::factory()->commercialEntity()->create([
                'actual_lender_id' => Lender::where('slug', $lenderSlug->value)->value('id'),
                'loan_type' => (string) $loanType,
                'bank_account_number' => '263692563',
                'requested_broker_fee' => 1100.50,
                'bank_bsb_number' => '085436',
                'customer_discount_rate' => 65,
                'sale_type' => (string) SaleType::dealer(),
                'quoted_bank_fees' => 300,
                'quoted_term_months' => 36,
                'requested_term_months' => 36,
                'actual_term_months' => 36,
                'requested_required_loan_amount' => 50000.50,
                'actual_required_loan_amount' => 55000.95,
                'quoted_balloon' => 3000,
                'requested_balloon' => 3000,
                'actual_balloon' => 3000,
                'lender_pepper_risk_tier' => 'A',
                'lender' => [
                    'financeOne' => [
                        'productType' => ProductType::comSSil(),
                    ],
                    'macquarie' => [
                        'repaymentAffordability' => YesNo::yes(),
                        'creditOption' => CreditOption::commExpress(),
                        'loanStatement' => YesNo::no(),
                        'accountReference' => 'sample details',
                        'financialReference' => 'FR001',
                    ],
                ],
                'requested_writing_rate' => 7.50,
            ])
        );

        // Purchases
        $application->purchases()->save(
            Purchase::factory()->motorVehicle()->make([
                'trade_in_description' => 'trade in description',
                'description' => 'purchase description',
                'purchase_price' => $purchasePrice,
                'lender' => [
                    'macquarie' => [
                        'assetSubtype' => AssetSubtype::motovCarsHireTravellersAu(),
                        'lvrBand' => LvrBand::bandA(),
                        'bodyType' => BodyType::sedan(),
                    ],
                ],
            ])
        );

        // People
        $primaryPerson = $application->people()->save(
            Person::factory()->primaryPerson()->create([
                'first_name' => 'Christopher',
                'last_name' => 'Simsarelli',
                'date_of_birth' => Date::parse($dateOfBirth), //  Used for credit checks in Society One UAT API
                'drivers_licence_number' => 'DT5566889', //  Used for credit checks in Society One UAT API
                'middle_name' => 'FFFPPPFFFPFP RSONE', // Used for credit checks in the Plenti uat API.
                'email' => 'chris@simsarelli.test',
                'lender_plenti_residency' => 'auPermanentResident',
                'drivers_licence_card_number' => '7410515',
                'medicare_colour_of_card' => MedicareColourOfCard::green(),
                'medicare_position_on_card' => 1,
                'medicare_expiry' => Date::now()->addYears(3),
                'drivers_licence_expiry' => Date::now()->addYears(3),
                'other_phone' => '0400000000',
                'lender_pepper_purpose' => 'Purchase the asset',
                'gender' => (string) Gender::male(),
                'mobile_phone' => '0413688492',
                'lender' => [
                    'macquarie' => [
                        'driversLicenceType' => LicenceType::full(),
                        'otherHasCircumstancesChanging' => YesNo::no(),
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

        // Addresses
        $currentAddress = $application->addresses()->save(
            Address::factory()->business()->create()
        );

        //Person Income
        $primaryPerson->incomes()->save(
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

        // Occupancies
        $currentOccupancy = $primaryPerson->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2011-01-01'),
            ])
        );
        $currentAddress->occupancies()->save($currentOccupancy);

        // Businesses
        $primaryBusiness = $application->businesses()->save(
            Business::factory()->primaryCompanyBusiness()->create([
                'abn_number' => $abn,
                'business_phone_number' => '0298765432',
                'lender' => [
                    'macquarie' => [
                        'isProprietaryCompany' => YesNo::yes(),
                    ],
                ],
            ])
        );

        $primaryBusiness->addresses()->attach($currentAddress);

        // Occupancies
        $currentOccupancy = $primaryPerson->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2010-01-01'),
            ])
        );

        $currentOccupancy->application()->associate($application);
        $currentAddress->occupancies()->save($currentOccupancy);

        // Liabilities
        $liability1 = $primaryBusiness->liabilities()->save(
            Liability::factory()->mortgageInvestment()->create([
                'interest_rate' => 3.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'Afterpay',
            ])
        );

        // Assets
        $asset1 = $primaryBusiness->assets()->save(
            Asset::factory()->investmentProperty()->create([
                'application_id' => $application->id,
            ])
        );
        $asset1->liabilities()->attach($liability1);
        $asset1->save();

        $part2 = $application->parts()->save(
            Part::factory()->individualPriority1()->make()
        );
        $part2->parent()->associate($application);
        $part2->child()->associate($primaryBusiness);
        $part2->save();

        $part3 = $application->parts()->save(
            Part::factory()->director()->make()
        );
        $part3->parent()->associate($primaryBusiness);
        $part3->child()->associate($primaryPerson);
        $part3->save();

        //Reference
        $application->references()->save(
            Reference::factory()->accountant()->create()
        );

        CalculationEngine::calculateValuesInApplication($application);
    }

    private function setupLenderConnectors(Model|User|null $user)
    {
        Connector::factory()->active()->pepperCommercial()->create([
            'owner_user_id' => $user->id,
        ]);

        Connector::factory()->active()->financeOne()->create([
            'owner_user_id' => $user->id,
        ]);

        Connector::factory()->active()->macquarie()->create([
            'owner_user_id' => $user->id,
        ]);
    }
}
