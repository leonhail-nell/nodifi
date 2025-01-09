<?php

declare(strict_types=1);

namespace App\ReferralHubs\Jobs;

use App\Documents;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use RuntimeException;

final class GenerateReferralHubAgreementDocument implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        private readonly Models\ReferralHubAgreement $agreement,
    ) {}

    public function handle(Documents\Documents $generator): void
    {
        throw_if(
            is_null($this->agreement->referralHub->group->referralAgreementExecutors()->first()),
            RuntimeException::class
        );

        $agreementDocument = new Documents\ReferralHubAgreement($this->agreement);

        // Save in the hub's folder
        $path = $generator
            ->generatePdf($agreementDocument)
            ->save(sprintf('groups/%s/referral-hub-agreements/%s.pdf', $this->agreement->referralHub->group->slug, $agreementDocument->name()));

        $this->agreement->update([
            'document_path' => $path,
        ]);
    }
}
