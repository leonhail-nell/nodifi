<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Box\Box;
use App\Documents\CreditGuideAndQuote;
use App\Documents\PrivacyDisclosure;
use App\Models\Application\Application;
use App\Models\Application as Models;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;

class CreatePrivacyAndCreditGuide implements ShouldQueue
{
    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    private ?Partner $partner;

    private readonly Models\Person $primaryApplicant;

    private readonly ?Models\PrivacyDisclosure $privacyDisclosure;

    private int $tempFolderId;

    public function __construct(private readonly Application $application)
    {
        $this->tempFolderId = (int) (config('boxapi.temp_folder_id') ?? config('boxapi.folder_id'));
        $this->primaryApplicant = $application->primaryApplicant();
        $this->privacyDisclosure = $this->primaryApplicant?->privacyDisclosure;
    }

    public function handle(Box $box)
    {
        $partner = Relationship::firstWhere('Nodifi_Username__c', $this->application->owner?->username);
        $this->partner = Partner::find($partner?->Partner__c);

        if (! $this->partner && ! $this->application->target?->isAssister()) {
            throw new Exception("No Partner for Application {$this->application->guid}");
        }

        if (! $this->privacyDisclosure) {
            throw new Exception("There is no current privacy disclosure for Application {$this->application->guid}");
        }

        // Fill the privacy docx template
        $privacy = $this->preparePrivacyDocument();

        // Fill the credit guide and quote docx
        $creditGuide = $this->prepareCreditGuideAndQuote();

        // Upload both files to our box working directory
        $privacyFile = $box->uploadFromContent(
            "Privacy-{$this->application->id}.docx",
            $privacy->contents(),
            $this->tempFolderId
        );

        $creditGuideAndQuoteFile = $box->uploadFromContent(
            "CreditGuideAndQuote-{$this->application->id}.docx",
            $creditGuide->contents(),
            $this->tempFolderId
        );

        // Create a sign request for both files
        $signRequest = $box->createSignRequest(
            email: $this->privacyDisclosure->email,
            fileIds: [$privacyFile->id, $creditGuideAndQuoteFile->id],
            destinationFolderId: $this->tempFolderId,
            recipients: [$privacy->broker->email]
        );

        $this->privacyDisclosure->update([
            'document_id' => $signRequest->id,
            'url' => $signRequest->url,
            'sent_at' => Date::now(),
        ]);
    }

    private function preparePrivacyDocument(): PrivacyDisclosure
    {
        return tap(match ($this->application->target) {
            ApplicationTarget::assister() => PrivacyDisclosure::forAssister($this->primaryApplicant),
            default => PrivacyDisclosure::forDirect($this->primaryApplicant, $this->partner)
        })->generate();
    }

    private function prepareCreditGuideAndQuote(): CreditGuideAndQuote
    {
        return tap(match ($this->application->target) {
            ApplicationTarget::assister() => CreditGuideAndQuote::forAssister($this->primaryApplicant),
            default => CreditGuideAndQuote::forDirect($this->primaryApplicant, $this->partner, $this->application->group->settings)
        })->generate();
    }
}
