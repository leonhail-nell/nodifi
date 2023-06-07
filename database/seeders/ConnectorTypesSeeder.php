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
                'name' => 'Now Finance Submission',
                'description' => 'Submit a Now Finance finance application.',
                'slug' => 'connector-submission-now-finance',
                'lender_submission_flow_slug' => 'lender-submission-now-finance',
                'active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Plenti Submission - Secured',
                'description' => 'Submit a Plenti secured finance application.',
                'slug' => 'connector-submission-plenti-secured',
                'lender_submission_flow_slug' => 'lender-submission-plenti',
                'active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Plenti Submission - Unsecured',
                'description' => 'Submit a Plenti unsecured finance application.',
                'slug' => 'connector-submission-plenti-unsecured',
                'lender_submission_flow_slug' => 'lender-submission-plenti',
                'active' => true,
            ],
            [
                'id' => 4,
                'name' => 'Society One Submission',
                'description' => 'Submit a Society One finance application.',
                'slug' => 'connector-submission-society-one',
                'lender_submission_flow_slug' => 'lender-submission-society-one',
                'active' => true,
            ],
            [
                'id' => 5,
                'name' => 'Pepper Submission',
                'description' => 'Submit a Pepper finance application.',
                'slug' => 'connector-submission-pepper',
                'lender_submission_flow_slug' => 'lender-submission-pepper',
                'active' => true,
            ],
            [
                'id' => 6,
                'name' => 'Morris Submission',
                'description' => 'Submit a Morris finance application.',
                'slug' => 'connector-submission-morris',
                'lender_submission_flow_slug' => 'lender-submission-morris',
                'active' => true,
            ],
            [
                'id' => 7,
                'name' => 'Wisr Submission',
                'description' => 'Submit a Wisr finance application.',
                'slug' => 'connector-submission-wisr',
                'lender_submission_flow_slug' => 'lender-submission-wisr',
                'active' => true,
            ],
            /**
             * Wisr Submission - Personal (8) has been combined with Wisr Subission - Asset (7) above.
             * `connector_types.slug` is unique, so we can't rename this one. We deactivate instead.
             */
            [
                'id' => 8,
                'name' => 'Wisr Submission - Personal',
                'description' => 'Submit a Wisr personal finance application.',
                'slug' => 'connector-submission-personal-wisr',
                'lender_submission_flow_slug' => 'lender-submission-wisr',
                'active' => false,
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
                'name' => 'Money Place Submission',
                'description' => 'Submit a Money Place finance application.',
                'slug' => 'connector-submission-money-place',
                'lender_submission_flow_slug' => 'lender-submission-money-place',
                'active' => true,
            ],
        ]);
    }
}
