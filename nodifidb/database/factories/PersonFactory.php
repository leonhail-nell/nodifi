<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
use App\Person;
use Illuminate\Support\Str;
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
        //'type_id'=>'integer',
        'first_name'=>$faker->firstName,
        'last_name'=>$faker->lastName,
        'date_of_birth'=>'datetime:Y-m-d',
        //'marital_status_pvid'=>'integer',
        'number_of_dependants'=>0,
        //'age_of_dependants'=>'string',
        'mobile_phone'=>$faker->phoneNumber,
        //'other_phone'=>'string',
        'email'=>$faker->unique()->safeEmail,
        /*'primary_country_of_citizenship_pvid'=>'integer',
        'secondary_country_of_citizenship_pvid'=>'integer',
        'visa_sub_class_id'=>'integer',
        'visa_expiry_date'=>'datetime:Y-m-d',
        'previous_bankrupt_pvid'=>'integer',
        'bankruptcy_status_pvid'=>'integer',
        'bankruptcy_declared_date'=>'datetime:Y-m-d',
        'bankruptcy_discharge_date'=>'datetime:Y-m-d',
        'medicare_number'=>'string',
        'drivers_licence_number'=>'string',
        'drivers_licence_state_pvid'=>'integer',
        'drivers_licence_card_number'=>'string',
        'drivers_licence_expiry'=>'datetime:Y-m-d',
        'passport_number'=>'string',
        'passport_expiry'=>'datetime:Y-m-d',
        'gender'=>'integer',
        'credit_status_pvid'=>'integer',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',*/
    ];
});
