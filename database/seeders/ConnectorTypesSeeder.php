<?php

namespace Database\Seeders;

use App\Enums\ConnectorTypeFeature;
use App\Enums\LenderSlug;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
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
                'lender_id' => Lender::where('slug', LenderSlug::NowFinance->value)->value('id'),
                'name' => 'Now Finance Submission',
                'description' => 'Submit a Now Finance finance application.',
                'slug' => 'connector-submission-now-finance',
                'lender_submission_flow_slug' => 'lender-submission-now-finance',
                'features' => ConnectorTypeFeature::ConsumerUnsecured->value,
                'active' => true,
            ],
            [
                'id' => 2,
                'lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
                'name' => 'Plenti Submission - Secured',
                'description' => 'Submit a Plenti secured finance application.',
                'slug' => 'connector-submission-plenti-secured',
                'lender_submission_flow_slug' => 'lender-submission-plenti',
                'features' => ConnectorTypeFeature::ConsumerSecured->value,
                'active' => true,
            ],
            [
                'id' => 3,
                'lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
                'name' => 'Plenti Submission - Unsecured',
                'description' => 'Submit a Plenti unsecured finance application.',
                'slug' => 'connector-submission-plenti-unsecured',
                'lender_submission_flow_slug' => 'lender-submission-plenti',
                'features' => ConnectorTypeFeature::ConsumerUnsecured->value,
                'active' => true,
            ],
            [
                'id' => 4,
                'lender_id' => Lender::where('slug', LenderSlug::SocietyOne->value)->value('id'),
                'name' => 'Society One Submission',
                'description' => 'Submit a Society One finance application.',
                'slug' => 'connector-submission-society-one',
                'lender_submission_flow_slug' => 'lender-submission-society-one',
                'features' => ConnectorTypeFeature::ConsumerUnsecured->value,
                'active' => true,
            ],
            [
                'id' => 5,
                'lender_id' => Lender::where('slug', LenderSlug::Pepper->value)->value('id'),
                'name' => 'Pepper Submission',
                'description' => 'Submit a Pepper finance application.',
                'slug' => 'connector-submission-pepper',
                'lender_submission_flow_slug' => 'lender-submission-pepper',
                'features' => array_reduce([
                    ConnectorTypeFeature::CommercialSecured,
                    ConnectorTypeFeature::CommercialUnsecured,
                    ConnectorTypeFeature::ConsumerSecured,
                    ConnectorTypeFeature::ConsumerUnsecured,
                ], fn (int $carry, ConnectorTypeFeature $feature) => $carry | $feature->value, 0),
                'active' => true,
            ],
            [
                'id' => 6,
                'lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
                'name' => 'Morris Submission',
                'description' => 'Submit a Morris finance application.',
                'slug' => 'connector-submission-morris',
                'lender_submission_flow_slug' => 'lender-submission-morris',
                'features' => ConnectorTypeFeature::CommercialSecured->value,
                'active' => true,
            ],
            [
                'id' => 7,
                'lender_id' => Lender::where('slug', LenderSlug::Wisr->value)->value('id'),
                'name' => 'Wisr Submission',
                'description' => 'Submit a Wisr finance application.',
                'slug' => 'connector-submission-wisr',
                'lender_submission_flow_slug' => 'lender-submission-wisr',
                'features' => ConnectorTypeFeature::ConsumerSecured->value | ConnectorTypeFeature::ConsumerUnsecured->value,
                'active' => true,
            ],
            /**
             * Wisr Submission - Personal (8) has been combined with Wisr Subission - Asset (7) above.
             * `connector_types.slug` is unique, so we can't rename this one. We deactivate instead.
             */
            [
                'id' => 8,
                'lender_id' => Lender::where('slug', LenderSlug::Wisr->value)->value('id'),
                'name' => 'Wisr Submission - Personal',
                'description' => 'Submit a Wisr personal finance application.',
                'slug' => 'connector-submission-personal-wisr',
                'lender_submission_flow_slug' => 'lender-submission-wisr',
                'active' => false,
            ],
            [
                'id' => 9,
                'lender_id' => null,
                'name' => 'Simple KYC',
                'description' => 'Populate business structures for an application using Simple KYC.',
                'slug' => 'connector-simple-kyc',
                'lender_submission_flow_slug' => '',
                'features' => null,
                'active' => false,
            ],
            [
                'id' => 12,
                'lender_id' => Lender::where('slug', LenderSlug::MoneyPlace->value)->value('id'),
                'name' => 'Money Place Submission',
                'description' => 'Submit a Money Place finance application.',
                'slug' => 'connector-submission-money-place',
                'lender_submission_flow_slug' => 'lender-submission-money-place',
                'features' => ConnectorTypeFeature::ConsumerUnsecured->value,
                'active' => true,
            ],
            [
                'id' => 10,
                'lender_id' => Lender::where('slug', LenderSlug::Money3->value)->value('id'),
                'name' => 'Money 3 Submission',
                'description' => 'Submit a Money3 finance application.',
                'slug' => 'connector-submission-money-3',
                'lender_submission_flow_slug' => 'lender-submission-money-3',
                'features' => ConnectorTypeFeature::ConsumerSecured->value,
                'active' => true,
            ],
            [
                'id' => 11,
                'lender_id' => Lender::where('slug', LenderSlug::FinanceOne->value)->value('id'),
                'name' => 'Finance One Submission',
                'description' => 'Submit a finance one finance application.',
                'slug' => 'connector-submission-finance-one',
                'lender_submission_flow_slug' => 'lender-submission-finance-one',
                'features' => ConnectorTypeFeature::ConsumerSecured->value | ConnectorTypeFeature::CommercialSecured->value,
                'active' => true,
            ],
            [
                'id' => 13,
                'lender_id' => Lender::where('slug', LenderSlug::Macquarie->value)->value('id'),
                'name' => 'Macquarie Submission',
                'description' => 'Submit a Macquarie finance application',
                'slug' => 'connector-submission-macquarie',
                'lender_submission_flow_slug' => 'lender-submission-macquarie',
                'features' => ConnectorTypeFeature::ConsumerSecured->value | ConnectorTypeFeature::CommercialSecured->value,
                'active' => false,
            ],
            [
                'id' => 14,
                'lender_id' => Lender::where('slug', LenderSlug::Westpac->value)->value('id'),
                'name' => 'Westpac Submission',
                'description' => 'Submit a Westpac finance application.',
                'slug' => 'connector-submission-westpac',
                'lender_submission_flow_slug' => 'lender-submission-westpac',
                'features' => ConnectorTypeFeature::CommercialSecured->value | ConnectorTypeFeature::CommercialUnsecured->value,
                'active' => true,
            ],
            [
                'id' => 15,
                'lender_id' => Lender::where('slug', LenderSlug::Capital->value)->value('id'),
                'name' => 'Capital Submission',
                'description' => 'Submit a Capital finance application.',
                'slug' => 'connector-submission-capital',
                'lender_submission_flow_slug' => 'lender-submission-capital',
                'features' => ConnectorTypeFeature::CommercialSecured->value | ConnectorTypeFeature::CommercialUnsecured->value,
                'active' => true,
            ],
        ]);
    }
}
