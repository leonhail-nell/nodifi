<?php

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Http\Helpers\Tests\FactoryHelpers as Helper;

use Faker\Generator as Faker;

$factory->define(Application::class, function (Faker $faker) {
    return [];
});

$factory->afterMaking(Application::class, function($resource) {
    $resource->group()->associate(Group::find(1)->first());
});

$factory->afterCreating(Application::class, function($resource) {

    // belongsTo
    $resource->creator()->associate(Helper::makeResource('users'));
    $resource->users()->save(Helper::makeResource('users'));

    // hasOne
    $resource->loan()->save(Helper::makeResource('loans'));
    $resource->box()->save(Helper::makeResource('boxes'));
    //$resource->salesforceCase()->save(Helper::makeResource('salesforce-cases'));

    // hasMany
    $resource->purchases()->save(Helper::makeResource('purchases'));
    $resource->addresses()->save(Helper::makeResource('addresses'));
    $resource->occupancies()->save(Helper::makeResource('occupancies'));
    $resource->people()->save(Helper::makeResource('people'));
    $resource->businesses()->save(Helper::makeResource('businesses'));
    $resource->references()->save(Helper::makeResource('references'));
    $resource->assets()->save(Helper::makeResource('assets'));
    $resource->liabilities()->save(Helper::makeResource('liabilities'));
    $resource->incomes()->save(Helper::makeResource('incomes'));
    $resource->expenses()->save(Helper::makeResource('expenses'));
    $resource->validations()->save(Helper::makeResource('validations'));
    $resource->flowStatuses()->save(Helper::makeResource('flow-statuses'));

    $resource->save();
});