<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssisterSubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'active' => $this->faker->randomElement([0, 1]),
            'external_reference' => $this->faker->uuid(),
            'assister_id' => Assister::factory(),
        ];
    }

    public function withApplication()
    {
        return $this->state(fn () => [
            'application_id' => Application::factory(),
        ]);
    }

    public function active()
    {
        return $this->state(fn () => [
            'active' => 1,
        ]);
    }

    public function setSfOpportunityId()
    {
        return $this->state(fn () => [
            'external_data' => ['sf-opportunity' => 'alreadyset'],
        ]);
    }

    public function withExternalData()
    {
        return $this->state(fn () => [
            'external_data' => [
                'sf-case' => 'xxxx',
                'sf-application-number' => 'xxxx',
                'sf-frontend-submission' => 'xxxx',
                'sf-opportunity' => 'xxxx',
            ],
        ]);
    }

    public function inactive()
    {
        return $this->state(fn () => [
            'active' => 0,
        ]);
    }

    public function null()
    {
        return $this->afterMaking(function (AssisterSubmission $assisterSubmission) {
            foreach (array_keys($assisterSubmission->getAttributes()) as $attribute) {
                $assisterSubmission->setAttribute($attribute, null);
            }
        });
    }
}
