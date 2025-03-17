<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Box\Box;
use App\Documents\BrokerAcknowledgement;
use App\Documents\Documents;
use App\Enablement\Exceptions\BrokerAcknowledgementException;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\ValidationException;

class CreateBrokerAcknowledgement implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    private readonly ?Models\BrokerAcknowledgement $brokerAcknowledgement;

    private int $tempFolderId;

    public function __construct(
        public readonly Models\Person $person,
    ) {
        $this->tempFolderId = (int) config('boxapi.temp_folder_id');
        $this->brokerAcknowledgement = $this->person->brokerAcknowledgement;
    }

    public function handle(
        Box $box,
        Documents $documents,
    ) {
        throw_unless(
            $this->person->application?->exists(),
            BrokerAcknowledgementException::personNotAssociatedToApplication()
        );

        throw_if(
            is_null($this->brokerAcknowledgement),
            ValidationException::withMessages([
                'application' => sprintf('There is no Broker Acknowledgement for application %s', $this->person->application->guid),
            ])
        );

        // Upload file to our box working directory
        $brokerAcknowledgementFile = $box->uploadFromContent(
            vsprintf('Broker-Acknowledgement-%s-%s-%s-%s.pdf', [
                $this->person->name(),
                $this->person->application->id,
                $this->person->id,
                $this->brokerAcknowledgement->id,
            ]),
            $documents->generatePdf(new BrokerAcknowledgement($this->person))->content(),
            $this->tempFolderId
        );

        $fileIds = [$brokerAcknowledgementFile?->id];

        // Create a sign request
        $signRequest = $box->createSignRequest(
            email: $this->brokerAcknowledgement->email,
            fileIds: $fileIds,
            destinationFolderId: $this->person->application->box?->folder ?: $this->tempFolderId,
            externalId: $this->person->application->guid,
            recipients: array_filter([
                $this->person->application->loan_writer?->email,
                $this->person->application->creditOfficer ? 'asset.support@loanmarketgroup.com' : null,
            ])
        );

        $this->brokerAcknowledgement->update([
            'document_id' => $signRequest?->id,
            'url' => $signRequest?->url,
            'expires_at' => Date::today()->addDays(Models\BrokerAcknowledgement::EXPIRATION_DAYS),
        ]);
    }
}
