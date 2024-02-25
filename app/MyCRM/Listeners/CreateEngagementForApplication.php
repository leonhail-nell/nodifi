<?php

declare(strict_types=1);

namespace App\MyCRM\Listeners;

use App\Events\Application\Created;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use App\MyCRM\Requests\CreateEntityAssetFinanceEngagement;
use App\MyCRM\Requests\CreateIndividualAssetFinanceEngagement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Omniphx\Forrest\Client;
use RuntimeException;

class CreateEngagementForApplication implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public Application $application;

    public function __construct(
        private Client $salesforce,
    ) {
    }

    public function shouldQueue(Created $event): bool
    {
        return $event->application?->group?->settings?->shouldCreateEngagement ?: false;
    }

    public function handle(Created $event)
    {
        $this->application = $event->application;

        if (! $this->application->group->settings->shouldCreateEngagement) {
            return;
        }

        if (! $this->application->lead) {
            return;
        }

        if ($this->application->lead->application_type?->isCommercial() && ! config('features.create_engagement.entity.enabled')) {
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
        $response = $this->resolveEngagementRequest()::fromApplication($this->application)->asUser(
            $this->fetchContactReference()
        )->send();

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

    /**
     * @return class-string<\App\MyCRM\Requests\CreateAssetFinanceEngagementRequest>
     *
     * @throws \RuntimeException
     */
    private function resolveEngagementRequest(): string
    {
        return match (true) {
            $this->application->isConsumer() => CreateIndividualAssetFinanceEngagement::class,
            $this->application->isCommercial() => CreateEntityAssetFinanceEngagement::class,
            default => throw new RuntimeException("Unable to determine asset finance engagement type for {$this->application->guid}")
        };
    }

    /**
     * This will be replaced with a field lookup on the user model in the future.
     */
    private function fetchContactReference(): string
    {
        $relationship = $this->salesforce->query(sprintf(
            "SELECT Partner_Contact_Reference_Number1__c FROM Relationship__c WHERE Nodifi_Username__c = '%s'",
            $this->application->owner->username
        ));

        throw_if(
            empty($relationship) || $relationship['totalSize'] !== 1,
            new RuntimeException("Unable to identify partner contact reference for {$this->application->owner->username}.")
        );

        throw_if(
            is_null($reference = $relationship['records'][0]['Partner_Contact_Reference_Number1__c'] ?? null),
            new RuntimeException("Partner was located but no contact reference exists for {$this->application->owner->username}.")
        );

        return $reference;
    }
}
