<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Part as PartEnum;
use Faker\Generator as Faker;
use Tests\Concerns\FactoryHelpers;

$factory->define(Part::class, function (Faker $faker) {
    return [
        'priority' => $faker->numberBetween(0, 32767), // Column is smallint
        'kind_id' => $faker->randomElement(['10-1', '11-3', '1-4', '4-4', '5-2', '6-3', '9-9', '2-7']),
    ];
});

$factory->state(Part::class, 'consumer-individual', fn () => [
    'kind_id' => PartEnum::applicant()->value,
    'priority' => 1,
]);

$factory->state(Part::class, 'individual-priority-1', fn () => [
    'kind_id' => PartEnum::applicant()->value,
    'priority' => 1,
]);

$factory->state(Part::class, 'individual-priority-2', fn () => [
    'kind_id' => PartEnum::applicant()->value,
    'priority' => 2,
]);

$factory->state(Part::class, 'non-borrowing-spouse', fn () => [
    'kind_id' => PartEnum::nonBorrowingSpouse()->value,
]);

$factory->state(Part::class, 'director', fn () => [
    'kind_id' => PartEnum::director()->value,
    'priority' => 0,
]);

$factory->state(Part::class, 'with-application', fn () => [
    'application_id' => FactoryHelpers::factory('applications'),
]);

$factory
    ->state(Part::class, 'null', [])
    ->afterMakingState(Part::class, 'null', function (Part $part) {
        foreach (array_keys($part->getAttributes()) as $attribute) {
            $part->setAttribute($attribute, null);
        }
    });
