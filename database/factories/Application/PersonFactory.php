<?php

namespace Database\Factories\Application;

use App\Lenders\Integrations\FinanceOne\Enum\LicenceClass;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceType;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Lixi\Enum\Gender;
use App\Nodifi\Lixi\Enum\MaritalStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

class PersonFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'kind_id' => (string) PersonKind::individual(),
            'first_name' => $this->faker->firstName(),
            'middle_name' => $this->faker->lastName(),
            'last_name' => $this->faker->lastName(),
            'date_of_birth' => $this->faker->date(),
            'marital_status' => $this->faker->randomElement(config('values.marital_statuses')),
            'number_of_dependants' => 0,
            'age_of_dependants' => $this->faker->randomDigit(),
            'mobile_phone' => $this->faker->phoneNumber(),
            'other_phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'primary_country_of_citizenship' => (string) Country::australia(),
            'secondary_country_of_citizenship' => (string) Country::newZealand(),
            'visa_expiry_date' => $this->faker->date(),
            'previous_bankrupt' => $this->faker->randomElement(config('values.boolean')),
            'bankruptcy_status' => $this->faker->randomElement(['n/a', 'in progress']),
            'bankruptcy_declared_date' => $this->faker->date(),
            'bankruptcy_discharge_date' => $this->faker->date(),
            'medicare_number' => $this->faker->ean13(),
            'medicare_expiry' => $this->faker->date('Y-m-d'),
            'medicare_colour_of_card' => $this->faker->randomElement(MedicareColourOfCard::toValues()),
            'medicare_position_on_card' => 1,
            'drivers_licence_state' => (string) State::southAustralia(),
            'drivers_licence_number' => $this->faker->ean8(),
            'drivers_licence_card_number' => $this->faker->isbn13(),
            'drivers_licence_expiry' => $this->faker->date(),
            'passport_number' => $this->faker->isbn13(),
            'passport_expiry' => $this->faker->date(),
            'passport_issue_date' => $this->faker->date(),
            'passport_country_of_issue' => Country::australia(),
            'gender' => $this->faker->randomElement(config('values.genders')),
            'credit_status' => (string) CreditStatus::noInfringements(),
            'visa' => '010',
            'comprehensive_credit_score' => 800,
            'lender_plenti_forsee_repayment' => $this->faker->randomElement([0, 1]),
            'other_first_name' => $this->faker->firstName(),
            'other_middle_name' => $this->faker->lastName(),
            'other_last_name' => $this->faker->lastName(),
            'lender_plenti_residency' => $this->faker->randomElement(config('values.lenders.plenti.residency')),
            'lender_society_one_visa_status' => $this->faker->randomElement(config('values.lenders.society_one.visa_status')),
            'lender_wisr_bank_statement_preference' => $this->faker->word(),
            'lender_wisr_illion_document' => $this->faker->word(),
        ];
    }

    public function consumerIndividual()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PersonKind::individual(),
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'date_of_birth' => '1990_05_05',
            'marital_status' => (string) MaritalStatus::single(),
            'number_of_dependants' => '0',
            'mobile_phone' => '0413688492',
            'other_phone' => '0413688492',
            'email' => 'johnsmith@emailaddress.com',
            'primary_country_of_citizenship' => (string) Country::australia(),
            'secondary_country_of_citizenship' => (string) Country::australia(),
            'previous_bankrupt' => 'No',
            'medicare_number' => '1234567890',
            'medicare_expiry' => today()->endOfYear(),
            'drivers_licence_number' => 'C1001',
            'drivers_licence_state' => (string) State::tasmania(),
            'drivers_licence_card_number' => '10293847',
            'drivers_licence_expiry' => '2027-05-01',
            'passport_number' => 'A123456',
            'passport_expiry' => Date::today()->endOfYear(),
            'gender' => (string) Gender::male(),
            'credit_status' => (string) CreditStatus::noInfringements(),
            'comprehensive_credit_score' => '999',
            'lender_plenti_forsee_repayment' => 0,
            'lender_society_one_visa_status' => 'Australian Citizen',
            'lender_wisr_bank_statement_preference' => 'credit-sense',
            'lender_wisr_illion_document' => '2DB9QBC3G',
            'lender' => [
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
        ]);
    }

    public function primaryPerson()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PersonKind::individual(),
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'marital_status' => (string) MaritalStatus::single(),
            'lender' => [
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
        ]);
    }

    public function secondaryPerson()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PersonKind::individual(),
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);
    }

    public function applicant()
    {
        return $this->afterCreating(function (Person $person) {
            $person->parentParts()->save(
                Part::factory()->individualPriority1()->create()
            );
        });
    }

    public function nonPrimaryApplicant()
    {
        return $this->afterCreating(function (Person $person) {
            $person->parentParts()->save(
                Part::factory()->individualPriority2()->create()
            );
        });
    }

    public function nonBorrowingSpouse()
    {
        return $this->afterCreating(function (Person $person) {
            $person->parentParts()->save(
                Part::factory()->nonBorrowingSpouse()->create()
            );
        });
    }

    public function director()
    {
        return $this->afterCreating(function (Person $person) {
            $person->parentParts()->save(
                Part::factory()->director()->create()
            );
        });
    }

    public function individualTrustee()
    {
        return $this->state(fn () => [
            'kind_id' => (string) PersonKind::individual(),
            'first_name' => 'Christian',
            'last_name' => 'Wolff',
        ]);
    }

    public function unsureCredit()
    {
        return $this->state(fn () => [
            'credit_status' => (string) CreditStatus::unsure(),
        ]);
    }

    public function paidInfringements()
    {
        return $this->state(fn () => [
            'credit_status' => (string) CreditStatus::paidInfringements(),
        ]);
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function withDriversLicence()
    {
        return $this->state([
            'drivers_licence_state' => 'South Australia',
            'drivers_licence_expiry' => Date::today()->endOfYear(),
            'drivers_licence_number' => 'AB1234',
            'drivers_licence_card_number' => '10293847',
        ]);
    }

    public function withoutDriversLicence()
    {
        return $this->state([
            'drivers_licence_state' => null,
            'drivers_licence_expiry' => null,
            'drivers_licence_number' => null,
            'drivers_licence_card_number' => null,
        ]);
    }

    public function withMedicare()
    {
        return $this->state([
            'medicare_number' => '1029384756',
            'medicare_expiry' => today()->endOfYear(),
            'medicare_colour_of_card' => MedicareColourOfCard::green(),
            'medicare_position_on_card' => 1,
        ]);
    }

    public function withoutMedicare()
    {
        return $this->state([
            'medicare_number' => null,
            'medicare_expiry' => null,
            'medicare_colour_of_card' => null,
            'medicare_position_on_card' => null,
        ]);
    }

    public function withPassport()
    {
        return $this->state([
            'passport_expiry' => today()->endOfYear(),
            'passport_number' => 'A1920387',
            'passport_issue_date' => today()->startOfYear()->subYears(9),
            'passport_country_of_issue' => Country::australia(),
        ]);
    }

    public function withoutPassport()
    {
        return $this->state([
            'passport_expiry' => null,
            'passport_number' => null,
            'passport_issue_date' => null,
            'passport_country_of_issue' => null,
        ]);
    }

    public function withCentrelinkIncome()
    {
        return $this->afterCreating(function (Person $person) {
            $person->incomes()->save(Income::factory()->centrelink()->make());
        });
    }

    public function withPaygIncome()
    {
        return $this->afterCreating(function (Person $person) {
            $person->incomes()->save(Income::factory()->currentPaygEmployment()->make());
        });
    }

    public function withRentalIncome()
    {
        return $this->afterCreating(function (Person $person) {
            $person->incomes()->save(Income::factory()->rental()->make());
        });
    }

    public function withSelfEmployedCompanyIncome()
    {
        return $this->afterCreating(function (Person $person) {
            $person->incomes()->save(Income::factory()->selfEmployed()->selfEmployedCompany()->make());
        });
    }

    public function withSelfEmployedSoleTraderIncome()
    {
        return $this->afterCreating(function (Person $person) {
            $person->incomes()->save(Income::factory()->selfEmployed()->selfEmployedSoleTrader()->make());
        });
    }

    public function withSelfEmployedOtherIncome()
    {
        return $this->afterCreating(function (Person $person) {
            $person->incomes()->save(Income::factory()->selfEmployed()->selfEmployedOther()->make());
        });
    }

    public function otherCitizenship()
    {
        return $this->state(fn () => [
            'primary_country_of_citizenship' => (string) Country::france(),
        ]);
    }

    public function withoutIdentification()
    {
        return $this->state(fn () => [
            'drivers_licence_state' => null,
            'drivers_licence_expiry' => null,
            'drivers_licence_number' => null,
            'drivers_licence_card_number' => null,
            'medicare_number' => null,
            'medicare_expiry' => null,
            'medicare_colour_of_card' => null,
            'medicare_position_on_card' => null,
            'passport_expiry' => null,
            'passport_number' => null,
            'passport_issue_date' => null,
            'passport_country_of_issue' => null,
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (Person $person) {
            foreach (array_keys($person->getAttributes()) as $attribute) {
                $person->setAttribute($attribute, null);
            }
        });
    }
}
