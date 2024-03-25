<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\CreditPaper>
 */
class CreditPaperFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'application_id' => Application::factory(),
            'user_id' => User::factory(),
        ];
    }

    public function withReport()
    {
        return $this->state(fn () => [
            'generated_at' => $this->faker->dateTime(),
            'report_uri' => 'https://nodifi.cloud/link-to-download-report',
        ]);
    }
}
