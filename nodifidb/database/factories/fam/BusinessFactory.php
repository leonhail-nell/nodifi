<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use Faker\Generator as Faker;

$factory->define(Business::class, fn (Faker $faker) => [
    'business_legal_name' => $faker->name(),
    'abn_number' => $faker->ean8(),
    'acn_number' => $faker->ean8(),
    'business_phone_number' => $faker->phoneNumber(),
    'registered_business_name' => $faker->name(),
    'nature_of_business' => $faker->name(),
    'date_registered_abn' => $faker->date(),
    'date_registered_gst' => $faker->date(),
    'gst_registered' => $faker->randomElement(config('values.boolean')),
    'deposit_available' => $faker->randomElement(config('values.boolean')),
    'last_tax_return_available' => $faker->randomElement(config('values.boolean')),
    'cash_flow_forecast_available' => $faker->randomElement(config('values.boolean')),
]);

$factory->state(Business::class, 'with-application', fn () => [
    'application_id' => factory(Application::class),
]);

$factory->state(Business::class, 'primary-company-business', fn () => [
    'kind_id' => BusinessKind::company()->value,
    'business_legal_name' => "Vianca's Corporation",
])->afterCreatingState(Business::class, 'primary-company-business', function (Business $business) {
    $business->parentParts()->save(
        factory(Part::class)->create([
            'priority' => 1,
            'kind_id' => (string) PartKind::applicant(),
        ])
    );
});

$factory->state(Business::class, 'company-trustee', fn () => [
    'kind_id' => (string) BusinessKind::company(),
    'business_legal_name' => 'Vandelay Industries',
]);

$factory->state(Business::class, 'commercial-company', fn () => [
    'kind_id' => BusinessKind::company()->value,
]);

$factory
    ->state(Business::class, 'null', fn () => [])
    ->afterMakingState(Business::class, 'null', function (Business $business) {
        foreach (array_keys($business->getAttributes()) as $attribute) {
            $business->setAttribute($attribute, null);
        }
    });
