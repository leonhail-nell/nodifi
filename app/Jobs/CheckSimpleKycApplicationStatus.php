<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\KycLookup;
use App\Nodifi\Enum\Kyc\LookupStatus;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;

class CheckSimpleKycApplicationStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public readonly KycLookup $kycLookup,
    ) {}

    public function handle(Client $client): void
    {
        if ($this->kycLookup->isFinalised()) {
            return;
        }

        $this->kycLookup->update([
            'status' => LookupStatus::InProgress,
        ]);

        try {
            $application = $client->getApplicationData($this->kycLookup->external_reference);

            if ($application->isComplete()) {
                $this->kycLookup->update([
                    'abn' => $application->businessOverview()->businessNumber,
                    'acn' => $application->businessOverview()->companyNumber,
                    'status' => LookupStatus::Complete,
                ]);
            }
        } catch (SimpleKycClientException $e) {
            // Incomplete apps just mean that we haven't got a finished result yet.
            if (! $e->isIncompleteApplication()) {
                // Catch other errors from the response, which could be invalid data etc.
                // Most of those errors are around invalid ABN/ACN/application ID that
                // shouldn't be a concern here as we don't allow manual data entry.
                $this->kycLookup->update([
                    'status' => LookupStatus::Failed,
                ]);
            }
        }

        $this->handleExpiration();
    }

    private function handleExpiration(): void
    {
        if ($this->kycLookup->isFinalised()) {
            return;
        }

        if (! $this->kycLookup->shouldExpire()) {
            // We've not got a final response yet and are within an acceptable
            // time period to wait for one; dispatch a delayed job to retry.
            static::dispatch($this->kycLookup)->delay(
                Date::now()->addSeconds(15)
            );

            return;
        }

        $this->kycLookup->update([
            'status' => LookupStatus::Expired,
        ]);
    }
}
