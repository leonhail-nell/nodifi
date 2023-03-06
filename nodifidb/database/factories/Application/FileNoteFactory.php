<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use Illuminate\Database\Eloquent\Factories\Factory;

class FileNoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'application_id' => Application::factory(),
            'sf_comment_body' => $this->faker->sentence(),
            'sf_file_note' => $this->faker->bothify('###??#-#?##'),
            'sf_lead' => $this->faker->bothify('##??#?-#?#?'),
            'sf_opportunity' => $this->faker->word(),
            'sf_is_published' => 1,
            'sf_created_date' => $this->faker->date('Y-m-d'),
            'sf_last_modified_date' => $this->faker->date('Y-m-d'),
            'sf_created_by' => '1',
            'sf_creator_name' => 'user',
            'sf_last_modified_by' => '2',
            'sf_last_modified_by_name' => 'user2',
        ];
    }
}
