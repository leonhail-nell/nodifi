<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
use App\Models\Application\Person;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Faker\Generator as Faker;

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| This directory should contain each of the model factory definitions for
| your application. Factories provide a convenient way to generate new
| model instances for testing / seeding your application's database.
|
*/

$factory->define(Person::class, function (Faker $faker) {
    return [
        'first_name'                       => $faker->firstName,
        'middle_name'                      => $faker->lastName,
        'last_name'                        => $faker->lastName,
        'date_of_birth'                    => $faker->date(),
        'marital_status'                   => $faker->randomElement(['single', 'married', 'divorced']),
        'number_of_dependants'             => 0,
        'age_of_dependants'                => $faker->randomDigit,
        'mobile_phone'                     => $faker->phoneNumber,
        'other_phone'                      => $faker->phoneNumber,
        'email'                            => $faker->unique()->safeEmail,
        'primary_country_of_citizenship'   => $faker->country,
        'secondary_country_of_citizenship' => $faker->country,
        'visa_sub_class_id'                => $faker->ean8,
        'visa_expiry_date'                 => $faker->date(),
        'previous_bankrupt'                => $faker->randomElement(['yes', 'no']),
        'bankruptcy_status'                => $faker->randomElement(['n/a', 'in progress']),
        'bankruptcy_declared_date'         => $faker->date(),
        'bankruptcy_discharge_date'        => $faker->date(),
        'medicare_number'                  => $faker->ean13,
        'drivers_licence_state'            => $faker->state,
        'drivers_licence_number'           => $faker->ean8,
        'drivers_licence_card_number'      => $faker->isbn13,
        'drivers_licence_expiry'           => $faker->date(),
        'passport_number'                  => $faker->isbn13,
        'passport_expiry'                  => $faker->date(),
        'gender'                           => $faker->randomDigit, // why is diz integer lol
        'credit_status'                    => $faker->word,
    ];
});

$factory->afterMaking(Person::class, function ($resource) {
    $resource->application()->associate(Helper::makeResource('applications'));
});

$factory->afterCreating(Person::class, function ($resource) {

    // belongsTo
    $resource->kind()->associate(Helper::getRandomRecords('kinds', [
        ['resource', 'people'],
        ['parent_kind_id', '<>', null]
    ]));

    // morphToMany
    $resource->incomes()->save(Helper::makeResource('incomes'));
    $resource->assets()->save(Helper::makeResource('assets'));
    $resource->liabilities()->save(Helper::makeResource('liabilities'));
    $resource->expenses()->save(Helper::makeResource('expenses'));

    // hasMany
    $resource->occupancies()->save(Helper::makeResource('occupancies'));

    // morphedByMany
    // ! [FLEX1-569]
    // $resource->parentBusinesses()->save(Helper::makeResource('businesses'));
    // $resource->parentLoans()->save(Helper::makeResource('loans'));
    $resource->parentParts()->save(Helper::makePart('parent', 'businesses'));

    // morphMany
    $resource->validations()->save(Helper::makeResource('validations'));

    $resource->save();
});
