<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\KycLookup;
use App\Nodifi\Enum\Kyc\LookupStatus;
use App\Nodifi\Enum\Kyc\SimpleKyc\ApplicationResponseType;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;

class CreateSimpleKycApplication implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public KycLookup $kycLookup,
    ) {}

    public function handle(Client $client): void
    {
        $this->kycLookup->update([
            'status' => LookupStatus::InProgress,
        ]);

        $application = $client->createApplication(
            $this->kycLookup->abn ?: '',
            $this->kycLookup->acn ?: '',
            ApplicationResponseType::Simple,
            $this->kycLookup->guid
        );

        $this->kycLookup->update([
            'external_reference' => $application->applicationId,
        ]);

        CheckSimpleKycApplicationStatus::dispatch($this->kycLookup)->delay(
            Date::now()->addSeconds(15)
        );
    }
}
