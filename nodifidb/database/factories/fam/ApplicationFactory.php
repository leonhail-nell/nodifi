<?php

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Box;
use App\Models\Application\Purchase;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Models\Application\Business;
use App\Models\Application\Reference;
use App\Models\Application\Asset;
use App\Models\Application\Liability;
use App\Models\Application\Income;
use App\Models\Application\Expense;
use App\Models\Application\Validation;

use App\Models\Application\Group;
use App\User;

use Faker\Generator as Faker;

$factory->define(Application::class, function (Faker $faker) {
    return [
        'guid' => $faker->uuid,
    ];
});

$factory->afterCreating(Application::class, function($resource) {
    $resource->user()->associate(factory(User::class)->create());
    // $resource->loan()->save(factory(Loan::class)->create());

    $resource->save();
});

// $factory->afterMaking(Application::class, function ($resource, $faker) {
//     $group = factory(Group::class)->make()->save();
//     $user = factory(User::class)->make()->save();

//     $resource->group()->associate($group);
//     $resource->user()->associate($user);

//     $resource->save();
// });
