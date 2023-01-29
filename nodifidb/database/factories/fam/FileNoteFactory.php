<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Application\Application;
use App\Models\Application\FileNote;
use Faker\Generator as Faker;

$factory->define(FileNote::class, function (Faker $faker) {
    return [
        'application_id' => factory(Application::class),
        'sf_comment_body' => $faker->sentence(),
        'sf_file_note' => $faker->bothify('###??#-#?##'),
        'sf_lead' => $faker->bothify('##??#?-#?#?'),
        'sf_opportunity' => $faker->word(),
        'sf_is_published' => 1,
        'sf_created_date' => $faker->date('Y-m-d'),
        'sf_last_modified_date' => $faker->date('Y-m-d'),
        'sf_created_by' => '1',
        'sf_creator_name' => 'user',
        'sf_last_modified_by' => '2',
        'sf_last_modified_by_name' => 'user2',
    ];
});
