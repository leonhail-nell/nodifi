<?php

declare(strict_types=1);

namespace Database\Seeders\Tests;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BeneficiaryType;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\CreditOption;
use App\Lenders\Integrations\Macquarie\Enum\LicenceType;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\TrustType;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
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
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\User;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class MacquarieCommercialApplicationTestSeeder extends Seeder
{
    public const APPLICATION_SECURED_MACQUARIE = '51b0dd12-40eb-4141-aacf-273b080afc7d';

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
        $loanType ??= LoanType::assetFinance();

        // Application
        /** @var \App\Models\Application\Application */
        $application = Application::factory()
            ->targetLender()
            ->withCommitments()
            ->withFlowStatuses()
            ->withActiveLenderSubmission(LenderSlug::Macquarie)
            ->create([
                'guid' => $guid,
                'owner_user_id' => $user->id,
            ]);

        // Loans
        $loan = $application->loan()->save(
            Loan::factory()->commercialEntity()->create([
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
                'lender' => [
                    'macquarie' => [
                        'repaymentAffordability' => YesNo::yes(),
                        'creditOption' => CreditOption::commExpress(),
                        'loanStatement' => YesNo::no(),
                        'financialReference' => 'FR001',
                        'accountReference' => 'sample details',
                    ],
                ],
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
                'lender' => [
                    'macquarie' => [
                        'otherHasCircumstancesChanging' => YesNo::yes(),
                        'driversLicenceType' => LicenceType::full(),
                        'beneficiaryType' => BeneficiaryType::class(),
                        'name' => 'Christopher John',
                    ],
                ],
            ])
        );

        $partnerPerson = $application->people()->save(
            Person::factory()->primaryPerson()->create([
                'first_name' => 'Jane',
                'last_name' => 'Simsarelli',
                'date_of_birth' => Date::parse('1986-11-10'),
                'drivers_licence_number' => 'DT5566889',
                'middle_name' => 'FFFPPPFFFPFP RSONE',
                'email' => 'jane@simsarelli.test',
                'lender_plenti_residency' => 'auPermanentResident',
                'drivers_licence_card_number' => '7410515',
                'medicare_colour_of_card' => MedicareColourOfCard::green(),
                'medicare_position_on_card' => 1,
                'medicare_expiry' => Date::now()->addYears(3),
                'drivers_licence_expiry' => Date::now()->addYears(3),
                'other_phone' => '0400000000',
                'lender_pepper_purpose' => 'Purchase the asset',
                'mobile_phone' => '0413688492',
                'gender' => (string) Gender::female(),
                'marital_status' => (string) MaritalStatus::single(),
                'lender' => [
                    'macquarie' => [
                        'otherHasCircumstancesChanging' => YesNo::yes(),
                        'driversLicenceType' => LicenceType::full(),
                        'beneficiaryType' => BeneficiaryType::class(),
                        'name' => 'Christopher John',
                    ],
                ],
            ])
        );

        // beneficial owner
        $beneficialOwnerPerson = $application->people()->save(
            Person::factory()->primaryPerson()->create([
                'first_name' => 'Glyzyl',
                'last_name' => 'Simsarelli',
                'date_of_birth' => Date::parse('1986-11-10'),
                'drivers_licence_number' => 'DT5566889',
                'middle_name' => 'FFFPPPFFFPFP RSONE',
                'email' => 'glyzyl@simsarelli.test',
                'lender_plenti_residency' => 'auPermanentResident',
                'drivers_licence_card_number' => '7410515',
                'medicare_colour_of_card' => MedicareColourOfCard::green(),
                'medicare_position_on_card' => 1,
                'medicare_expiry' => Date::now()->addYears(3),
                'drivers_licence_expiry' => Date::now()->addYears(3),
                'other_phone' => '0400000000',
                'lender_pepper_purpose' => 'Purchase the asset',
                'mobile_phone' => '0413688492',
                'marital_status' => (string) MaritalStatus::single(),
                'gender' => (string) Gender::female(),
                'lender' => [
                    'macquarie' => [
                        'otherHasCircumstancesChanging' => YesNo::yes(),
                        'driversLicenceType' => LicenceType::full(),
                        'beneficiaryType' => BeneficiaryType::class(),
                        'name' => 'Christopher John',
                    ],
                ],
            ])
        );

        // trustee
        $trusteePerson = $application->people()->save(
            Person::factory()->primaryPerson()->create([
                'first_name' => 'May',
                'last_name' => 'Simsarelli',
                'date_of_birth' => Date::parse('1986-11-10'),
                'drivers_licence_number' => 'DT5566889',
                'middle_name' => 'FFFPPPFFFPFP RSONE',
                'email' => 'glyzyl@simsarelli.test',
                'lender_plenti_residency' => 'auPermanentResident',
                'drivers_licence_card_number' => '7410515',
                'medicare_colour_of_card' => MedicareColourOfCard::green(),
                'medicare_position_on_card' => 1,
                'medicare_expiry' => Date::now()->addYears(3),
                'drivers_licence_expiry' => Date::now()->addYears(3),
                'mobile_phone' => '0413688492',
                'other_phone' => '0400000000',
                'lender_pepper_purpose' => 'Purchase the asset',
                'gender' => (string) Gender::female(),
                'marital_status' => (string) MaritalStatus::single(),
                'lender' => [
                    'macquarie' => [
                        'otherHasCircumstancesChanging' => YesNo::yes(),
                        'driversLicenceType' => LicenceType::full(),
                        'beneficiaryType' => BeneficiaryType::individual(),
                        'name' => 'Melanie Danao',
                    ],
                ],
            ])
        );

        // Addresses
        $currentAddress = $application->addresses()->save(
            Address::factory()->business()->create()
        );

        // Businesses
        $primaryBusiness = $application->businesses()->save(
            Business::factory()->primaryCompanyBusiness()->create([
                'abn_number' => '85661663681',
                'acn_number' => '661663681',
                'nature_of_business' => 'Test Business',
                'registered_business_name' => 'Quantum Inc',
                'business_phone_number' => null,
                'date_registered_abn' => '2011-10-02',
                'business_legal_name' => 'Quantum Inc',
                'lender' => [
                    'macquarie' => [
                        'isProprietaryCompany' => YesNo::yes(),
                        'organisationType' => TrustType::familyTrust(),
                    ],
                ],
            ])
        );

        $trustBusiness = $application->businesses()->save(
            Business::factory()->create([
                'kind_id' => (string) BusinessKind::trust(),
                'abn_number' => '85661663681',
                'acn_number' => '661663681',
                'nature_of_business' => 'Test Business',
                'registered_business_name' => 'Quantum and Time Inc',
                'business_phone_number' => '0298765432',
                'date_registered_abn' => '2010-10-02',
                'business_legal_name' => 'Converge Inc',
                'lender' => [
                    'macquarie' => [
                        'isProprietaryCompany' => YesNo::yes(),
                        'organisationType' => TrustType::familyTrust(),
                    ],
                ],
            ])
        );

        $trusteeBusiness = $application->businesses()->save(
            Business::factory()->companyTrustee()->create([
                'abn_number' => '85661663681',
                'acn_number' => '661663681',
                'nature_of_business' => 'Test Business',
                'registered_business_name' => 'Quantum Inc',
                'business_phone_number' => '0298765432',
                'date_registered_abn' => '2012-11-02',
                'lender' => [
                    'macquarie' => [
                        'isProprietaryCompany' => YesNo::yes(),
                        'organisationType' => TrustType::familyTrust(),
                    ],
                ],
            ])
        );

        $partnerBusiness = $application->businesses()->save(
            Business::factory()->companyPartner()->create([
                'abn_number' => '85661663681',
                'nature_of_business' => 'Test Business',
                'registered_business_name' => 'Quantum Inc',
                'business_phone_number' => '0298765432',
                'date_registered_abn' => '2012-11-02',
                'lender' => [
                    'macquarie' => [
                        'isProprietaryCompany' => YesNo::yes(),
                        'organisationType' => TrustType::familyTrust(),
                    ],
                ],
            ])
        );

        $primaryBusiness->addresses()->attach($currentAddress);
        $trustBusiness->addresses()->attach($currentAddress);
        $trusteeBusiness->addresses()->attach($currentAddress);
        $partnerBusiness->addresses()->attach($currentAddress);

        // Occupancies
        $currentOccupancy = $primary->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'residential_situation' => (string) ResidentialSituation::renterPrivate(),
                'start_date' => Date::parse('2010-01-01'),
            ])
        );

        $currentOccupancy2 = $partnerPerson->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2010-01-01'),
            ])
        );

        $currentOccupancy3 = $beneficialOwnerPerson->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2010-01-01'),
            ])
        );

        $currentOccupancy4 = $trusteePerson->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2010-01-01'),
            ])
        );

        $currentOccupancy->application()->associate($application);
        $currentOccupancy2->application()->associate($application);
        $currentOccupancy3->application()->associate($application);
        $currentOccupancy4->application()->associate($application);
        $currentAddress->occupancies()->save($currentOccupancy);
        $currentAddress->occupancies()->save($currentOccupancy2);
        $currentAddress->occupancies()->save($currentOccupancy3);
        $currentAddress->occupancies()->save($currentOccupancy4);

        // Person Income
        $primary->incomes()->save(
            $directorIncome = Income::factory()->currentCompanyDirectorIncome()->create([
                'abn' => '85661663681',
                'start_date' => '2001-08-01',
                'employment_contact_person' => 'Halie Okuneva',
                'job_title' => 'Director',
                'end_date' => null,
                'employer_name' => 'Test Employer',
                'nature_of_business' => 'IT',
            ])
        )->application()->associate($application)->save();

        $currentAddress->incomes()->save($directorIncome);

        $trusteePerson->incomes()->save(
            $trusteePersonIncome = Income::factory()->currentSelfEmployed()->create([
                'abn' => '85661663681',
                'start_date' => '2001-08-01',
                'employment_contact_person' => 'Halie Okuneva',
                'job_title' => 'Director',
                'end_date' => null,
                'employer_name' => 'Test Employer',
                'nature_of_business' => 'IT',
            ])
        )->application()->associate($application)->save();

        $currentAddress->incomes()->save($trusteePersonIncome);

        // Business Income
        $primaryBusiness->incomes()->save(
            Income::factory()->currentBusinessIncome()->create()
        );

        $trustBusiness->incomes()->save(
            Income::factory()->currentBusinessIncome()->create()
        );

        $partnerBusiness->incomes()->save(
            Income::factory()->currentBusinessIncome()->create()
        );

        // Liabilities
        $liability1 = $primaryBusiness->liabilities()->save(
            Liability::factory()->mortgageInvestment()->create([
                'interest_rate' => 3.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'Afterpay',
                'end_date' => '2009-08-06',
            ])
        );

        $liability2 = $partnerPerson->liabilities()->save(
            Liability::factory()->mortgageInvestment()->create([
                'interest_rate' => 4.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'AMP',
                'end_date' => '2009-08-06',
            ])
        );

        $liability3 = $trusteePerson->liabilities()->save(
            Liability::factory()->mortgageInvestment()->create([
                'interest_rate' => 4.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'AMP',
                'end_date' => '2009-08-06',
            ])
        );

        $liability4 = $primary->liabilities()->save(
            Liability::factory()->carLoan()->create([
                'interest_rate' => 4.75,
                'to_be_paid_out' => 'Yes',
                'financial_institution' => 'AMP',
                'end_date' => '2009-08-06',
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

        // Partner asset
        $asset2 = $partnerPerson->assets()->save(
            Asset::factory()->investmentProperty()->create([
                'application_id' => $application->id,
            ])
        );

        $asset2->liabilities()->attach($liability2);
        $asset2->save();

        // Trustee asset
        $asset3 = $trusteePerson->assets()->save(
            Asset::factory()->investmentProperty()->create([
                'application_id' => $application->id,
            ])
        );

        $asset3->liabilities()->attach($liability3);
        $asset3->save();

        $asset4 = $primary->assets()->save(
            Asset::factory()->vehicleMotor()->create([
                'application_id' => $application->id,
            ])
        );

        $asset4->liabilities()->attach($liability4);
        $asset4->save();

        // Partner Income
        $partnerPerson->incomes()->save(
            $partnerIncome = Income::factory()->selfEmployedCompany()->create([
                'abn' => '85661663681',
                'employment_contact_person' => 'Abbigail Casper',
                'estimated_term_in_months' => null,
                'job_title' => 'Manager',
                'nature_of_business' => 'Test Business',
                'income_situation' => (string) IncomeSituation::current(),
                'start_date' => '2011-08-01',
                'end_date' => null,
                'employer_name' => 'Test Employer',
            ])
        )->application()->associate($application)->save();

        $currentAddress->incomes()->save($partnerIncome);

        // Expense
        $expense1 = $primary->expenses()->save(
            Expense::factory()->carLoan()->create([
            ])
        );
        $application->expenses()->save($expense1);
        $liability4->expenses()->save($expense1);

        // Parts
        $part2 = $application->parts()->save(
            Part::factory()->individualPriority1()->make()
        );
        $part2->parent()->associate($loan);
        $part2->child()->associate($primaryBusiness);
        $part2->save();

        $part = $application->parts()->save(
            Part::factory()->director()->make()
        );
        $part->parent()->associate($primaryBusiness);
        $part->child()->associate($primary);
        $part->save();

        $part3 = $application->parts()->save(
            Part::factory()->beneficialOwner()->make()
        );
        $part3->parent()->associate($primaryBusiness);
        $part3->child()->associate($beneficialOwnerPerson);
        $part3->save();

        $part4 = $application->parts()->save(
            Part::factory()->trustee()->make()
        );
        $part4->parent()->associate($primaryBusiness);
        $part4->child()->associate($trusteePerson);
        $part4->save();

        $part5 = $application->parts()->save(
            Part::factory()->partner()->make()
        );
        $part5->parent()->associate($primaryBusiness);
        $part5->child()->associate($partnerPerson);
        $part5->save();

        $part6 = $application->parts()->save(
            Part::factory()->partner()->make()
        );
        $part6->parent()->associate($primaryBusiness);
        $part6->child()->associate($partnerBusiness);
        $part6->save();

        $part7 = $application->parts()->save(
            Part::factory()->trustee()->make()
        );
        $part7->parent()->associate($primaryBusiness);
        $part7->child()->associate($trusteeBusiness);
        $part7->save();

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
