<?php

declare(strict_types=1);

namespace Database\Factories\Evaluations;

use App\Models\Evaluations\Dataset;
use Illuminate\Database\Eloquent\Factories\Factory;

class EvaluationRunFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dataset_id' => Dataset::factory(),
        ];
    }
}
