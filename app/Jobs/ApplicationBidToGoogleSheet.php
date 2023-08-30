<?php

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;

class ApplicationBidToGoogleSheet implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public Application $application;

    public ?string $tenantName;

    public function __construct(Application $application, ?string $tenantName = '')
    {
        $this->application = $application;
        $this->tenantName = $tenantName;
    }

    public function handle(): void
    {
        $client = tap(App::make(Client::class), function (Client $client) {
            $client->setScopes(Sheets::SPREADSHEETS);
        });

        (new Sheets($client))
            ->spreadsheets_values
            ->append(
                config('google.bid_documents.document_id'),
                config('google.bid_documents.sheets.range'),
                $this->generateValueRange(),
                config('google.bid_documents.sheets.params'),
            );
    }

    private function generateValueRange(): ValueRange
    {
        $lenders = $this->application->bid?->bidLenders ?: collect();

        return new ValueRange([
            'values' => [
                [
                    data_get($this->application->eventLogs->first(), 'created_at') ?: '',
                    $this->tenantName,
                    data_get($this->application, 'owner.username') ?: '',
                    $this->application->applicationName(),
                    data_get($this->application, 'bid.client_lender_preference') ?: '',
                    data_get($this->application, 'bid.client_additional_payments') ?: '',
                    data_get($this->application, 'bid.client_settlement') ?: '',
                    data_get($this->application, 'bid.customer_priorities_ratings') ?: '',
                    data_get($this->application, 'bid.other_priorities') ?: '',
                    data_get($lenders->firstWhere('lender_type', 'Primary'), 'lender_name') ?: '',
                    data_get($this->application, 'bid.recommendation_circumstances') ?: '',
                    data_get($this->application, 'bid.recommendation_cost') ?: '',
                    data_get($this->application, 'bid.recommendation_needs_objectives') ?: '',
                    data_get($this->application, 'bid.recommendation_other') ?: '',
                    data_get($this->application, 'bid.recommendation_priorities') ?: '',
                    data_get($lenders->firstWhere('lender_type', 'Alternative'), 'lender_name') ?: '',
                    data_get($this->application, 'bid.why_this_lender') ?: '',
                    data_get($this->application, 'bid.tmd_client_fit') ?: '',
                    data_get($this->application, 'bid.tmd_client_recommendation_reason') ?: '',
                    data_get($this->application, 'bid.tmd_client_recommendation_reason_other') ?: '',
                    data_get($this->application, 'bid.referral_partner_name') ?: '',
                    data_get($this->application, 'bid.file_url') ?: '',
                ],
            ],
        ]);
    }
}
