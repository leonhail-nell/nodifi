<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Box\Box;
use App\Documents\CreditGuideAndQuote;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\PrivacyDisclosure;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;

class CreatePrivacyAndCreditGuide implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    private readonly Models\Application $application;

    private ?Partner $partner;

    private ?Relationship $relationship;

    private readonly ?Models\PrivacyDisclosure $privacyDisclosure;

    private int $tempFolderId;

    public function __construct(public readonly Models\Person $person)
    {
        $this->tempFolderId = (int) (config('boxapi.temp_folder_id') ?? config('boxapi.folder_id'));
        $this->application = $person->application;
        $this->privacyDisclosure = $this->person?->privacyDisclosure;
    }

    public function handle(Box $box)
    {
        if (! $this->application->target?->isAssister()) {
            $this->relationship = Relationship::firstWhere('Nodifi_Username__c', $this->application->owner?->username);
            $this->partner = Partner::find($this->relationship?->Partner__c);

            throw_if(is_null($this->partner), DocumentGenerationFailed::noPartner($this->application));
        }

        throw_if(
            is_null($this->privacyDisclosure),
            DocumentGenerationFailed::noDocument(Models\PrivacyDisclosure::class, $this->application),
        );

        // Fill the privacy docx template
        $privacy = $this->preparePrivacyDocument();

        // Fill the credit guide and quote docx
        $creditGuide = $this->prepareCreditGuideAndQuote();

        // Upload both files to our box working directory
        $privacyFile = $box->uploadFromContent(
            "Privacy-{$this->application->id}-{$this->person->id}.docx",
            $privacy->contents(),
            $this->tempFolderId
        );

        $creditGuideAndQuoteFile = $box->uploadFromContent(
            "CreditGuideAndQuote-{$this->application->id}-{$this->person->id}.docx",
            $creditGuide->contents(),
            $this->tempFolderId
        );

        // Create a sign request for both files
        $signRequest = $box->createSignRequest(
            email: $this->privacyDisclosure->email,
            fileIds: [$privacyFile->id, $creditGuideAndQuoteFile->id],
            destinationFolderId: $this->tempFolderId,
            recipients: [$privacy->broker->email],
            externalId: $this->application->guid
        );

        $this->privacyDisclosure->update([
            'document_id' => $signRequest->id,
            'url' => $signRequest->url,
            'sent_at' => Date::now(),
        ]);

        SendPrivacyAndCreditGuideNotification::dispatch($this->person);
    }

    private function preparePrivacyDocument(): PrivacyDisclosure
    {
        return tap(match ($this->application->target) {
            ApplicationTarget::assister() => PrivacyDisclosure::forAssister($this->person),
            default => PrivacyDisclosure::forDirect($this->person, $this->partner, $this->relationship)
        })->generate();
    }

    private function prepareCreditGuideAndQuote(): CreditGuideAndQuote
    {
        return tap(match ($this->application->target) {
            ApplicationTarget::assister() => CreditGuideAndQuote::forAssister($this->person),
            default => CreditGuideAndQuote::forDirect(
                $this->person,
                $this->partner,
                $this->application->group->settings,
                $this->relationship,
            )
        })->generate();
    }
}
