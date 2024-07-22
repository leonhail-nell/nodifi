<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Application as Models;
use App\Models\Webhooks\WebhookNotification;
use App\Models\Webhooks\WebhookSubscription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Prompts\Progress;

use function Laravel\Prompts\info;
use function Laravel\Prompts\progress;

class MigrateFamResourcesToSnowflakes extends SnowflakeMigrationCommand
{
    protected $signature = 'snowflake:migrate-fam';

    protected $description = 'Migrate all FAM resources in a tenant to use Snowflake IDs';

    private $resource = 'addresses';

    private $query;

    public function resource(): string
    {
        return $this->resource;
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function migrate(): void
    {
        info('Migrating FAM resources...');

        foreach ([
            Models\UserSetting::class,
            Models\AssisterSubmission::class,
            Models\Purchase::class,
            Models\Address::class,
            Models\Asset::class,
            Models\BidLender::class,
            Models\Bid::class,
            Models\Box::class,
            Models\Calculation::class,
            Models\Commitment::class,
            Models\Connector::class,
            Models\CreditProposalDisclosure::class,
            Models\KycLookup::class,
            Models\Lead::class,
            Models\LenderQuoteAlgorithm::class,
            Models\LenderSubmission::class,
            Models\Loan::class,
            Models\MappingResult::class,
            Models\Occupancy::class,
            Models\Organisation::class,
            Models\Part::class,
            Models\PrivacyDisclosure::class,
            Models\QuoteSetting::class,
            Models\Quote::class,
            Models\Reference::class,
            Models\Sub::class,
            Models\TermGroup::class,
            Models\Term::class,
            Models\Validation::class,
            Models\Visa::class,
            WebhookNotification::class,
            WebhookSubscription::class,
            Models\EventLog::class,
            Models\FileNote::class,
        ] as $model) {
            // We need to reset the resource and audit path on each iteration here otherwise
            // we will end up recording all ID changes for all resources in a single file.
            $this->resource = ($resource = Str::of($model)->classBasename()->snake()->lower())->toString();

            $this->query = $model::where('id', '<', $this->epochSnowflake());

            $this->ensureAuditPathExists();

            $steps = $this->query()->count();

            if ($steps === 0) {
                info("There are no {$resource->plural()} to migrate.");

                continue;
            }

            progress(
                label: "Migrating {$resource->plural()}",
                steps: $steps,
                callback: function ($_, Progress $progress) {
                    $this
                        ->query()->select('id')
                        ->cursor()
                        ->each(function ($model) use ($progress) {
                            $id = $model->getKey();
                            $snowflake = $model->newUniqueId();

                            $model->forceFill(['id' => $snowflake])->save();

                            // Loans are linked to applicants on the parts table
                            if ($model instanceof Models\Loan) {
                                DB::table('parts')->where([
                                    'parent_partable_id' => $id,
                                    'parent_partable_type' => 'loans',
                                ])->update([
                                    'parent_partable_id' => $snowflake,
                                ]);
                            }

                            $this->recordMigration($id, $snowflake);

                            $progress->advance();
                        });
                });
        }
    }
}
