<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\Group;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Tests\Concerns\HasPayloads;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\EquifaxReport>
 */
class EquifaxReportFactory extends Factory
{
    use HasPayloads;

    /**
     * Define the model's default state.
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'group_id' => Group::factory()->canOwnApplications(),
            'equifax_id' => $this->faker->numerify('####-####-####'),
            'report_type' => ReportType::ScoreSeeker,
            'current_address' => '12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
            'status' => Status::Pending,
            'request' => $this->loadXml('tests/fixtures/xml/equifax/equifax-report-request.xml'),
            'response' => $this->loadXml('tests/fixtures/xml/equifax/equifax-report-response.xml'),
            'score_seeker_report_type' => ScoreSeekerReportType::Behavioural,
            'account_type' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
            'enquiry_amount' => $this->faker->randomFloat(),
            'file_number' => $this->faker->name(),
            'permission_type' => PermissionType::ConsumerCommercial,
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
        ];
    }

    public function failed()
    {
        return $this->state([
            'status' => Status::Failed,
        ]);
    }

    public function success()
    {
        return $this->state([
            'status' => Status::Complete,
        ]);
    }

    private function loadXml(string $path): string
    {
        return preg_replace("/>[\\s\r\n]*</", '><', file_get_contents(base_path($path)));
    }
}
