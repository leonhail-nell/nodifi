<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\Lookups\Wisr\BankStatementPreference;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Lixi\Enum\Gender;
use App\Nodifi\Lixi\Enum\MaritalStatus;
use Faker\Generator as Faker;

$factory->define(Person::class, function (Faker $faker) {
    return [
        'kind_id' => PersonKind::individual()->value,
        'first_name' => $faker->firstName(),
        'middle_name' => $faker->lastName(),
        'last_name' => $faker->lastName(),
        'date_of_birth' => $faker->date(),
        'marital_status' => $faker->randomElement(config('values.marital_statuses')),
        'number_of_dependants' => 0,
        'age_of_dependants' => $faker->randomDigit(),
        'mobile_phone' => $faker->phoneNumber(),
        'other_phone' => $faker->phoneNumber(),
        'email' => $faker->unique()->safeEmail(),
        'primary_country_of_citizenship' => Country::australia()->value,
        'secondary_country_of_citizenship' => Country::newZealand()->value,
        'visa_expiry_date' => $faker->date(),
        'previous_bankrupt' => $faker->randomElement(config('values.boolean')),
        'bankruptcy_status' => $faker->randomElement(['n/a', 'in progress']),
        'bankruptcy_declared_date' => $faker->date(),
        'bankruptcy_discharge_date' => $faker->date(),
        'medicare_number' => $faker->ean13(),
        'medicare_expiry' => $faker->date(),
        'medicare_colour_of_card' => $faker->randomElement(MedicareColourOfCard::toValues()),
        'medicare_position_on_card' => 1,
        'drivers_licence_state' => State::southAustralia()->value,
        'drivers_licence_number' => $faker->ean8(),
        'drivers_licence_card_number' => $faker->isbn13(),
        'drivers_licence_expiry' => $faker->date(),
        'passport_number' => $faker->isbn13(),
        'passport_expiry' => $faker->date(),
        'passport_issue_date' => $faker->date(),
        'passport_country_of_issue' => Country::australia(),
        'gender' => $faker->randomElement(config('values.genders')),
        'credit_status' => CreditStatus::noInfringements()->value,
        'visa' => '010',
        'comprehensive_credit_score' => 500,
        'lender_plenti_forsee_repayment' => $faker->randomElement([0, 1]),
        'other_first_name' => $faker->firstName(),
        'other_middle_name' => $faker->lastName(),
        'other_last_name' => $faker->lastName(),
        'lender_plenti_residency' => $faker->randomElement(config('values.lenders.plenti.residency')),
        'lender_society_one_visa_status' => $faker->randomElement(config('values.lenders.society_one.visa_status')),
        'lender_wisr_bank_statement_preference' => $faker->randomElement(BankStatementPreference::toValues()),
        'lender_wisr_illion_document' => $faker->word(),
    ];
});

$factory->state(Person::class, 'consumer-individual', fn () => [
    'kind_id' => PersonKind::individual()->value,
    'first_name' => 'Jane',
    'last_name' => 'Smith',
    'date_of_birth' => '1990-05-05',
    'marital_status' => MaritalStatus::single()->value,
    'number_of_dependants' => '0',
    'mobile_phone' => '0413688492',
    'other_phone' => '0413688492',
    'email' => 'johnsmith@emailaddress.com',
    'primary_country_of_citizenship' => Country::australia()->value,
    'secondary_country_of_citizenship' => Country::australia()->value,
    'previous_bankrupt' => 'No',
    'medicare_number' => '1234567890',
    'medicare_expiry' => today()->endOfYear(),
    'drivers_licence_number' => 'C1001',
    'drivers_licence_state' => State::tasmania()->value,
    'drivers_licence_card_number' => '10293847',
    'drivers_licence_expiry' => '2027-05-01',
    'passport_number' => 'A123456',
    'passport_expiry' => today()->endOfYear(),
    'gender' => Gender::male()->value,
    'credit_status' => CreditStatus::noInfringements()->value,
    'comprehensive_credit_score' => '999',
    'lender_plenti_forsee_repayment' => 0,
    'lender_society_one_visa_status' => 'Australian Citizen',
    'lender_wisr_bank_statement_preference' => 'credit-sense',
    'lender_wisr_illion_document' => '2DB9QBC3G',
]);

$factory->state(Person::class, 'primary-person', fn () => [
    'kind_id' => PersonKind::individual()->value,
    'first_name' => 'Jane',
    'last_name' => 'Smith',
]);

$factory
    ->state(Person::class, 'applicant', fn () => [])
    ->afterCreatingState(Person::class, 'applicant', function (Person $person) {
        $person->parentParts()->save(
            factory(Part::class)->state('individual-priority-1')->create()
        );
    });

$factory
    ->state(Person::class, 'non-primary-applicant', fn () => [])
    ->afterCreatingState(Person::class, 'non-primary-applicant', function (Person $person) {
        $person->parentParts()->save(
            factory(Part::class)->state('individual-priority-2')->create()
        );
    });

$factory->state(Person::class, 'secondary-person', fn () => [
    'kind_id' => PersonKind::individual()->value,
    'first_name' => 'John',
    'last_name' => 'Smith',
]);

$factory->state(Person::class, 'non-borrowing-spouse', fn () => [
    'kind_id' => PersonKind::individual()->value,
    'first_name' => 'Jane',
    'last_name' => 'Smith',
])->afterCreatingState(Person::class, 'non-borrowing-spouse', function (Person $person) {
    $person->parentParts()->save(
        factory(Part::class)->state('non-borrowing-spouse')->make()
    );
});

$factory->state(Person::class, 'director', fn () => [
    'kind_id' => PersonKind::individual()->value,
    'first_name' => 'Tim',
    'last_name' => 'Apple',
])->afterCreatingState(Person::class, 'director', function (Person $person) {
    $person->parentParts()->save(
        factory(Part::class)->state('director')->make()
    );
});

$factory->state(Person::class, 'individual-trustee', fn () => [
    'kind_id' => PersonKind::individual()->value,
    'first_name' => 'Christian',
    'last_name' => 'Wolff',
]);

$factory->state(Person::class, 'unsure-credit', function (Faker $faker) {
    return [
        'credit_status' => CreditStatus::unsure()->value,
    ];
});

$factory->state(Person::class, 'paid-infringements', function (Faker $faker) {
    return [
        'credit_status' => CreditStatus::paidInfringements()->value,
    ];
});

$factory->state(Person::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory->state(Person::class, 'with-drivers-licence', fn () => [
    'drivers_licence_state' => 'South Australia',
    'drivers_licence_expiry' => today()->endOfYear(),
    'drivers_licence_number' => 'AB1234',
    'drivers_licence_card_number' => '10293847',
]);

$factory->state(Person::class, 'without-drivers-licence', fn () => [
    'drivers_licence_state' => null,
    'drivers_licence_expiry' => null,
    'drivers_licence_number' => null,
    'drivers_licence_card_number' => null,
]);

$factory->state(Person::class, 'with-medicare', fn () => [
    'medicare_number' => '1029384756',
    'medicare_expiry' => today()->endOfYear(),
    'medicare_colour_of_card' => MedicareColourOfCard::green(),
    'medicare_position_on_card' => 1,
]);

$factory->state(Person::class, 'without-medicare', fn () => [
    'medicare_number' => null,
    'medicare_expiry' => null,
    'medicare_colour_of_card' => null,
    'medicare_position_on_card' => null,
]);

$factory->state(Person::class, 'with-passport', fn () => [
    'passport_expiry' => today()->endOfYear(),
    'passport_number' => 'A1920387',
    'passport_issue_date' => today()->startOfYear()->subYears(9),
    'passport_country_of_issue' => Country::australia(),
]);

$factory->state(Person::class, 'without-passport', fn () => [
    'passport_expiry' => null,
    'passport_number' => null,
    'passport_issue_date' => null,
    'passport_country_of_issue' => null,
]);

$factory
    ->state(Person::class, 'null', [])
    ->afterMakingState(Person::class, 'null', function (Person $person) {
        foreach (array_keys($person->getAttributes()) as $attribute) {
            $person->setAttribute($attribute, null);
        }
    });
