<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use Faker\Generator as Faker;

$factory->define(FlowStatus::class, fn (Faker $faker) => [
    'flow_id' => factory(Flow::class),
    'current_step' => $faker->randomDigit(),
]);
