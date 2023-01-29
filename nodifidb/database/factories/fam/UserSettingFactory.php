<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\UserSetting;
use Faker\Generator as Faker;

$factory->define(UserSetting::class, function (Faker $faker) {
    return [
        'bid' => $faker->randomElement([0, 1, null]),
        'b2b' => $faker->randomElement([0, 1, null]),
        'assister' => $faker->randomElement([0, 1, null]),
        'locked_rate' => $faker->randomElement([0, 1, null]),
        'locked_discount' => $faker->numberBetween(0, 100),
        'can_submit_app_own' => $faker->randomElement([0, 1]),
        'can_submit_app_others' => $faker->randomElement([0, 1]),
        'can_select_app_owner_own' => $faker->randomElement([0, 1]),
        'can_select_app_owner_others' => $faker->randomElement([0, 1]),
        'attach_to_users_on_applications_created' => $faker->randomElement([0, 1]),
        'attach_to_users_on_applications_updated' => $faker->randomElement([0, 1]),
        'can_select_application' => $faker->randomElement([0, 1]),
        'can_select_quote' => $faker->randomElement([0, 1]),
        'can_select_tnf' => $faker->randomElement([0, 1]),
        'can_select_scenario' => $faker->randomElement([0, 1]),
        'can_select_app_consumer_asset' => $faker->randomElement([0, 1]),
        'can_select_app_consumer_personal' => $faker->randomElement([0, 1]),
        'can_select_app_commercial_asset' => $faker->randomElement([0, 1]),
        'can_select_app_commercial_funding' => $faker->randomElement([0, 1]),
        'can_select_app_inspector' => $faker->randomElement([0, 1, null]),
        'asset_broker' => $faker->randomElement([0, 1]),
    ];
});
