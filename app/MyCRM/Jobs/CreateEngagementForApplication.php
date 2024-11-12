<?php

declare(strict_types=1);

namespace App\MyCRM\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\MyCRM\Connector\MyCRMConnector;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;
use RuntimeException;

class CreateEngagementForApplication implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    private Application $application;

    public function __construct(
        public Lead $lead,
    ) {}

    public function handle(Client $salesforce)
    {
        if (! $this->lead->application) {
            return;
        }

        $this->application = $this->lead->application;

        if (! $this->application->group?->usesNodifiCrm()) {
            return;
        }

        if ($this->application->group->settings->shouldCreateEngagement !== true) {
            return;
        }

        if ($this->lead->application_type?->isCommercial() && ! config('features.create_engagement.entity.enabled')) {
            return;
        }

        if (is_null($this->application->owner?->mycrm_id)) {
            Log::info("Unable to create enagagement for Application {$this->application->id}: mycrm_id is not set for user {$this->application->owner?->id}.");

            return;
        }

        $engagement = $this->createAssetFinanceEngagement();

        $this->application->update([
            'source_external_reference' => sprintf('Engagement-%s-AssetFinance', $engagement),
        ]);
    }

    /**
     * @throws \RuntimeException
     */
    private function createAssetFinanceEngagement(): string
    {
        $connector = MyCRMConnector::onBehalfOfUser($this->application->owner?->mycrm_id ?: '');

        $response = match (true) {
            ($this->application->isConsumer() || $this->application->isCommercialIndividual()) => $connector->engagement()->createIndividual($this->application),
            $this->application->isCommercial() => $connector->engagement()->createEntity($this->application),
            default => throw new RuntimeException("Unable to determine asset finance engagement type for {$this->application->guid}")
        };

        throw_if(
            $response->failed(),
            new RuntimeException('Unable to create asset finance engagement.'),
        );

        throw_if(
            is_null($id = $response->json('engagementId')),
            new RuntimeException('Unable to identify engagement ID from response.')
        );

        return (string) $id;
    }
}
