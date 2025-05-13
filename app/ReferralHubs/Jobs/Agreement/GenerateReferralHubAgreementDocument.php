<?php

declare(strict_types=1);

namespace App\ReferralHubs\Jobs\Agreement;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Actions\Agreement as Action;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class GenerateReferralHubAgreementDocument implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    protected function __construct(
        private ReferralHubAgreement $agreement,
    ) {}

    public function handle(
        Action\GenerateReferralHubAgreementDocument $generateReferralHubAgreementDocument,
    ): void {
        $generateReferralHubAgreementDocument->__invoke($this->agreement);
    }
}
