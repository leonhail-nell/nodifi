<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\Business;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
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
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'group_id' => Group::factory()->canOwnApplications(),
            'equifax_id' => $this->faker->numerify('####-####-####'),
            'report_type' => ReportType::ScoreSeeker,
            'description' => 'Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
            'status' => Status::Pending,
            'request' => $this->loadXml('tests/fixtures/xml/equifax/equifax-report-request.xml'),
            'response' => $this->loadXml('tests/fixtures/xml/equifax/equifax-report-response.xml'),
            'form_request' => [
                'reportType' => ScoreSeekerReportType::Behavioural->value,
                'accountTypeCode' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
                'enquiryAmount' => 1500.0,
                'fileNumber' => '',
                'permissionType' => PermissionType::ConsumerCommercial->value,
                'firstGivenName' => 'Anne',
                'familyName' => 'Hunt',
                'currentAddress' => [
                    'unitNumber' => '12',
                    'streetNumber' => '4',
                    'streetName' => 'Hunstman',
                    'streetType' => 'CTR',
                    'suburb' => 'Pyrmont',
                    'state' => 'NSW',
                    'countryCode' => 'AU',
                    'postcode' => '2011',
                ],
            ],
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

    public function withParent(Person|Business|Purchase $parent): self
    {
        return $this->afterCreating(function (EquifaxReport $report) use ($parent) {
            $parent->equifaxReports()->attach($report);
        });
    }

    private function loadXml(string $path): string
    {
        return preg_replace("/>[\\s\r\n]*</", '><', file_get_contents(base_path($path)));
    }
}
