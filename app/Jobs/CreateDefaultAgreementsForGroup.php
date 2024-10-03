<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Group;
use App\ReferralHubs\Actions\Agreement\CreateInitialReferralHubAgreements;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class CreateDefaultAgreementsForGroup implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    protected function __construct(
        private readonly Group $group,
    ) {}

    public function handle(
        CreateInitialReferralHubAgreements $createInitialReferralHubAgreements,
    ): void {
        $createInitialReferralHubAgreements->__invoke($this->group);
    }
}
