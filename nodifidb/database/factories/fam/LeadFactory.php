<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Lead;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Lead::class, function (Faker $faker) {
    return [
        'application_id' => factory(Application::class),
        'application_type' => 'Consumer - Individual',
        'loan_type' => 'Asset Finance',
        'form' => 'Start Quote',
        'form_version' => 1,
        'expanded' => 1,
        'finance_for_business_purposes' => null,
        'financials_available' => null,
        'person_1_first_name' => $faker->firstName(),
        'person_1_middle_name' => $faker->firstName(),
        'person_1_last_name' => $faker->lastName(),
        'person_1_email' => $faker->safeEmail(),
        'person_1_mobile' => $faker->e164PhoneNumber(),
        'person_1_address_1_street_number' => '262',
        'person_1_address_1_street_name' => 'Marion',
        'person_1_address_1_street_type' => 'Road',
        'person_1_address_1_suburb' => 'Netley',
        'person_1_address_1_state' => 'South Australia',
        'person_1_address_1_postcode' => '5037',
        'person_1_address_1_country' => 'Australia',
        'business_1_abn_number' => '19619419028',
        'business_1_gst_registered' => 'Yes',
        'purchase_1_purchase_price' => '50000',
    ];
});

$factory->state(Lead::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory->state(Lead::class, 'tick-n-flick', fn () => [
    'form' => 'Tick n Flick',
]);

$factory->state(Lead::class, 'scenario', fn () => [
    'form' => 'Scenario',
]);

$factory->state(Lead::class, 'quick-quote', fn () => [
    'form' => 'Quick Quote',
]);

$factory->state(Lead::class, 'price-my-car', fn () => [
    'form' => 'Price My Car',
    'person_1_mobile' => '0484371494',
]);

$factory->state(Lead::class, 'car-buyers', fn () => [
    'form' => 'Car Buyers',
    'person_1_mobile' => '0484371494',
]);

$factory->state(Lead::class, 'leadify', fn () => [
    'form' => 'Leadify',
    'person_1_mobile' => '0484371494',
]);

$factory->state(Lead::class, 'start-quote', fn () => [
    'form' => 'Start Quote',
]);

$factory->state(Lead::class, 'without-address', fn () => [
    'person_1_address_1_street_number' => null,
    'person_1_address_1_street_name' => null,
    'person_1_address_1_street_type' => null,
    'person_1_address_1_suburb' => null,
    'person_1_address_1_state' => null,
    'person_1_address_1_postcode' => null,
    'person_1_address_1_country' => null,
]);

$factory->state(Lead::class, 'with-purchase-fields', fn () => [
    'purchase_1_nvic' => 'Test',
    'purchase_1_year_of_manufacture' => '2020',
    'purchase_1_make' => 'Test',
    'purchase_1_model' => 'Test',
    'purchase_1_variant' => 'Test',
]);

$factory
    ->state(Lead::class, 'null', [])
    ->afterMakingState(Lead::class, 'null', function (Lead $lead) {
        foreach (array_keys($lead->getAttributes()) as $attribute) {
            $lead->setAttribute($attribute, null);
        }
    });
