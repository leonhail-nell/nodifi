<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Box\Box;
use App\Documents\Actions\CreditGuideAndQuote;
use App\Documents\Actions\PrivacyForApplicant;
use App\Documents\Documents;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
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

    private readonly ?Models\PrivacyDisclosure $privacyDisclosure;

    private int $tempFolderId;

    public function __construct(public readonly Models\Person $person)
    {
        $this->tempFolderId = (int) (config('boxapi.temp_folder_id') ?? config('boxapi.folder_id'));
        $this->application = $person->application;
        $this->privacyDisclosure = $this->person?->privacyDisclosure;
    }

    public function handle(
        Box $box,
        Documents $documents,
        PrivacyForApplicant $privacyForApplicant,
        CreditGuideAndQuote $creditGuideAndQuote,
    ) {
        throw_if(
            is_null($this->privacyDisclosure),
            DocumentGenerationFailed::noDocument(Models\PrivacyDisclosure::class, $this->application),
        );

        // Fill the privacy docx template
        $privacy = $privacyForApplicant($this->person);

        // Upload both files to our box working directory
        $privacyFile = $box->uploadFromContent(
            vsprintf('Privacy-%s-%s-%s-%s.pdf', [
                $this->person->name(),
                $this->application->id,
                $this->person->id,
                $this->privacyDisclosure->id,
            ]),
            $documents->generatePdf($privacy)->content(),
            $this->tempFolderId
        );

        $fileIds = [$privacyFile->id];

        if ($this->application->isConsumer()) {
            $creditGuide = $creditGuideAndQuote($this->person);

            $creditGuideAndQuoteFile = $box->uploadFromContent(
                vsprintf('CreditGuideAndQuote-%s-%s-%s-%s.pdf', [
                    $this->person->name(),
                    $this->application->id,
                    $this->person->id,
                    $this->privacyDisclosure->id,
                ]),
                $documents->generatePdf($creditGuide)->content(),
                $this->tempFolderId
            );

            array_push($fileIds, $creditGuideAndQuoteFile->id);
        }

        // Create a sign request for both files
        $signRequest = $box->createSignRequest(
            email: $this->privacyDisclosure->email,
            fileIds: $fileIds,
            destinationFolderId: $this->tempFolderId,
            externalId: $this->application->guid,
            recipients: array_filter([
                $this->application->loan_writer->email,
                $this->application->target?->isAssister() ? 'asset.support@loanmarketgroup.com' : null,
            ])
        );

        $this->privacyDisclosure->update([
            'document_id' => $signRequest->id,
            'url' => $signRequest->url,
            'sent_at' => Date::now(),
        ]);

        SendPrivacyAndCreditGuideNotification::dispatch($this->person);
    }
}
