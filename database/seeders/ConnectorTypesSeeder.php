<?php

namespace Database\Seeders;

use App\Models\Application\ConnectorType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class ConnectorTypesSeeder extends Seeder
{
    public function run(): void
    {
        $this->data()->each(function (array $record) {
            ConnectorType::updateOrCreate(Arr::only($record, [
                'id',
                'slug',
            ]), Arr::except($record, [
                'id',
                'slug',
            ]));
        });
    }

    protected function data(): Collection
    {
        return collect([
            [
                'id' => 1,
                'name' => 'Now Finance Submission - Personal',
                'description' => 'Submit a Now Finance personal finance application',
                'slug' => 'connector-submission-personal-now-finance',
                'lender_submission_flow_slug' => 'lender-submission-now-finance',
                'active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Plenti Submission - Asset',
                'description' => 'Submit a Plenti asset finance application',
                'slug' => 'connector-submission-asset-plenti',
                'lender_submission_flow_slug' => 'lender-submission-plenti',
                'active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Plenti Submission - Personal',
                'description' => 'Submit a Plenti personal finance application',
                'slug' => 'connector-submission-personal-plenti',
                'lender_submission_flow_slug' => 'lender-submission-plenti',
                'active' => true,
            ],
            [
                'id' => 4,
                'name' => 'Society One Submission - Personal',
                'description' => 'Submit a Society One personal finance application',
                'slug' => 'connector-submission-personal-society-one',
                'lender_submission_flow_slug' => 'lender-submission-society-one',
                'active' => true,
            ],
            [
                'id' => 5,
                'name' => 'Pepper Submission - Asset',
                'description' => 'Submit a Pepper asset finance application',
                'slug' => 'connector-submission-asset-pepper',
                'lender_submission_flow_slug' => 'lender-submission-pepper',
                'active' => true,
            ],
            [
                'id' => 6,
                'name' => 'Morris Submission - Asset',
                'description' => 'Submit a Morris asset finance application',
                'slug' => 'connector-submission-asset-morris',
                'lender_submission_flow_slug' => 'lender-submission-morris',
                'active' => true,
            ],
            [
                'id' => 7,
                'name' => 'Wisr Auto Submission - Asset',
                'description' => 'Submit a Wisr asset finance application',
                'slug' => 'connector-submission-asset-wisr-auto',
                'lender_submission_flow_slug' => 'lender-submission-wisr',
                'active' => true,
            ],
            [
                'id' => 8,
                'name' => 'Wisr Submission - Personal',
                'description' => 'Submit a Wisr personal finance application',
                'slug' => 'connector-submission-personal-wisr',
                'lender_submission_flow_slug' => 'lender-submission-wisr',
                'active' => true,
            ],
            [
                'id' => 9,
                'name' => 'Simple KYC',
                'description' => 'Populate business structures for an application using Simple KYC.',
                'slug' => 'connector-simple-kyc',
                'lender_submission_flow_slug' => '',
                'active' => true,
            ],
            [
                'id' => 12,
                'name' => 'Money Place Submission - Secured',
                'description' => 'Submit a Money Place asset finance application',
                'slug' => 'connector-submission-secured-money-place',
                'lender_submission_flow_slug' => 'lender-submission-money-place',
                'active' => true,
            ],
            [
                'id' => 13,
                'name' => 'Money Place Submission - Unecured',
                'description' => 'Submit a Money Place personal loan application',
                'slug' => 'connector-submission-unsecured-money-place',
                'lender_submission_flow_slug' => 'lender-submission-money-place',
                'active' => true,
            ],
        ]);
    }
}
