<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'content' => $this->faker->paragraph(),
            'subject' => $this->faker->title(),
            'public' => false,
            'created_by_id' => User::factory(),
        ];
    }

    public function public(): static
    {
        return $this->state(fn (): array => [
            'public' => true,
        ]);
    }

    /**
     * Indicate that the note belongs to an application.
     */
    public function forApplication(?Application $application = null): static
    {
        return $this->for($application ?? Application::factory(), 'noteable');
    }

    /**
     * Indicate that the note belongs to an individual.
     */
    public function forIndividual(?Individual $individual = null): static
    {
        return $this->for($individual ?? Individual::factory(), 'noteable');
    }

    /**
     * Indicate that the note belongs to an organisation.
     */
    public function forOrganisation(?Organisation $organisation = null): static
    {
        return $this->for($organisation ?? Organisation::factory(), 'noteable');
    }
}
