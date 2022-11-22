<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Person as PersonEnum;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Lixi\Enum\Gender;
use App\Nodifi\Lixi\Enum\MaritalStatus;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Person::class, function (Faker $faker) {
    return [
        'kind_id' => PersonEnum::individual()->value,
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
        'drivers_licence_state' => State::southAustralia()->value,
        'drivers_licence_number' => $faker->ean8(),
        'drivers_licence_card_number' => $faker->isbn13(),
        'drivers_licence_expiry' => $faker->date(),
        'passport_number' => $faker->isbn13(),
        'passport_expiry' => $faker->date(),
        'gender' => $faker->randomElement(config('values.genders')),
        'credit_status' => CreditStatus::noInfringements()->value,
        'visa' => '010',
        'lender_plenti_forsee_repayment' => $faker->randomElement([0, 1]),
        'comprehensive_credit_score' => 500,
        'passport_issue_date' => $faker->date(),
        'medicare_expiry' => $faker->date(),
        'colour_of_card' => $faker->randomElement(config('values.colour_of_card')),
        'position_on_card' => 0,
        'passport_country_of_issue' => Country::australia()->value,
        'medicare_colour_of_card' => $faker->randomElement(MedicareColourOfCard::toValues()),
        'medicare_position_on_card' => 0,
        'lender_plenti_residency' => $faker->randomElement(config('values.lenders.plenti.residency')),
        'lender_society_one_visa_status' => $faker->randomElement(config('values.lenders.society_one.visa_status')),
    ];
});

$factory->state(Person::class, 'consumer-individual', fn () => [
    'kind_id' => PersonEnum::individual()->value,
    'first_name' => 'Jane',
    'last_name' => 'Smith',
    'date_of_birth' => '1990_05_05',
    'marital_status' => MaritalStatus::single()->value,
    'number_of_dependants' => '0',
    'mobile_phone' => '0413688492',
    'other_phone' => '0413688492',
    'email' => 'johnsmith@emailaddress.com',
    'primary_country_of_citizenship' => Country::australia()->value,
    'secondary_country_of_citizenship' => Country::australia()->value,
    'previous_bankrupt' => 'No',
    'medicare_number' => '1234567890',
    'drivers_licence_number' => 'C1001',
    'drivers_licence_state' => State::tasmania()->value,
    'drivers_licence_card_number' => '3',
    'drivers_licence_expiry' => '2027_05_01',
    'passport_number' => 'PT89172346',
    'passport_expiry' => '2022_02_15',
    'gender' => Gender::male()->value,
    'credit_status' => CreditStatus::noInfringements()->value,
    'comprehensive_credit_score' => '999',
    'lender_plenti_forsee_repayment' => 0,
]);

$factory->state(Person::class, 'primary-person', fn () => [
        'kind_id' => PersonEnum::individual()->value,
        'first_name' => 'Jane',
        'last_name' => 'Smith',
]);

$factory->state(Person::class, 'secondary-person', fn () => [
    'kind_id' => PersonEnum::individual()->value,
    'first_name' => 'John',
    'last_name' => 'Smith',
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
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory->state(Person::class, 'primary-person', fn () => [
        'kind_id' => PersonEnum::individual()->value,
        'first_name' => 'Jane',
        'last_name' => 'Smith',
]);

$factory->state(Person::class, 'secondary-person', fn () => [
    'kind_id' => PersonEnum::individual()->value,
    'first_name' => 'John',
    'last_name' => 'Smith',
]);

$factory
    ->state(Person::class, 'null', [])
    ->afterMakingState(Person::class, 'null', function (Person $person) {
        foreach (array_keys($person->getAttributes()) as $attribute) {
            $person->setAttribute($attribute, null);
        }
    });
