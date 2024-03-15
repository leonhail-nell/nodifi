<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\Group;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Tests\Concerns\HasPayloads;

class EquifaxReportFactory extends Factory
{
    use HasPayloads;

    /**
     * Define the model's default state.
     */
    public function definition()
    {
        $requestPath = base_path('tests/fixtures/xml/equifax/equifax-report-request.xml');
        $responsePath = base_path('tests/fixtures/xml/equifax/equifax-report-response.xml');

        return [
            'user_id' => User::factory(),
            'group_id' => Group::factory()->canOwnApplications(),
            'equifax_id' => $this->faker->uuid(),
            'report_type' => ReportType::ScoreSeeker,
            'description' => $this->faker->sentence(),
            'status' => Status::Pending,
            'request' => file_get_contents($requestPath),
            'response' => file_get_contents($responsePath),
        ];
    }
}
