<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\EventLog;
use Faker\Generator as Faker;

$factory->define(EventLog::class, function (Faker $faker) {
    return [
        'ip' => '192.168.41.1',
    ];
});
