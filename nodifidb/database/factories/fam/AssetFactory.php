<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds\Asset as AssetEnum;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Asset::class, function (Faker $faker) {
    return [
        'asset_description'     => $faker->text(100),
        'asset_value'           => $faker->randomFloat(),
        'bank_account_name'     => $faker->name(),
        'bank_account_number'   => $faker->bankAccountNumber,
        'bsb_number'            => $faker->bankAccountNumber,
        'being_refinanced'      => $faker->randomElement(config('values.boolean')),
        'being_sold_traded'     => $faker->randomElement(config('values.boolean')),
        'covered_by_insurance'  => $faker->randomElement(config('values.boolean')),
        'description_other'     => $faker->text(100),
        'financial_institution' => 'Westpac',
        'make'                  => $faker->monthName(),
        'model'                 => $faker->year(),
        'other_institution'     => $faker->name(),
        'year_of_manufacture'   => $faker->year(),
    ];
});

$factory->state(Asset::class, 'with-application', function (Faker $faker) {
    return [
        'application_id' => FactoryHelpers::factory('applications'),
    ];
});

$factory->state(Asset::class, 'investment-property', fn () => [
    'kind_id' => AssetEnum::investmentProperty()->value,
    'asset_value' => 123456,
]);

$factory->state(Asset::class, 'personal-account', fn () => [
    'kind_id' => AssetEnum::personalAccount()->value,
    'asset_value' => 54321,
]);

$factory->state(Asset::class, 'owner-occupied', fn () => [
    'kind_id' => AssetEnum::ownerOccupied()->value,
    'asset_value' => 4321,
]);

$factory
    ->state(Asset::class, 'null', [])
    ->afterMakingState(Asset::class, 'null', function (Asset $asset) {
        foreach (array_keys($asset->getAttributes()) as $attribute) {
            $asset->setAttribute($attribute, null);
        }
    });
