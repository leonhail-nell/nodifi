<?php

declare(strict_types=1);

namespace App\MyCRM\Listeners;

use App\Events\Application\Created;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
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

        $engagement = $this->createAssetFinanceEngagement();

        $this->application->update([
            'source_external_reference' => sprintf('Engagement-%s-AssetFinance', $engagement),
        ]);
    }

    /**
     * This will be replaced with a field lookup on the user model in the future.
     *
     * @throws \RuntimeException
     */
    private function fetchPartnerRecord(): string
    {
        $relationship = Relationship::findByNodifiUsername($this->application->owner->username);

        throw_if(
            empty($relationship),
            new RuntimeException("Unable to find account for `{$this->application->owner->username}`.")
        );

        $partner = Partner::find($relationship->Partner__c);

        throw_if(
            empty($partner),
            new RuntimeException("Unable to find partner for user `{$this->application->owner->username}`."),
        );

        throw_if(
            is_null($reference = $partner->Partner_Contact_Reference_Number1__c),
            new RuntimeException("Unable to identify partner reference for `{$this->application->owner->username}`.")
        );

        return (string) $reference;
    }

    /**
     * @throws \RuntimeException
     */
    private function createAssetFinanceEngagement(): string
    {
        $response = $this->resolveEngagementRequest()::fromApplication($this->application)->asUser(
            $this->fetchPartnerRecord()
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
}
