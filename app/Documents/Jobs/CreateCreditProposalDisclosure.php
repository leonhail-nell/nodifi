<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Box\Box;
use App\Documents\Actions\CreditProposalDisclosure;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;

class CreateCreditProposalDisclosure implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    /** @var \App\Documents\DataTransferObjects\Applicant[] */
    public readonly array $applicants;

    public readonly ?Models\CreditProposalDisclosure $creditProposalDisclosure;

    public ?Partner $partner;

    public ?Relationship $relationship;

    private int $tempFolderId;

    public function __construct(public readonly Models\Application $application)
    {
        $this->applicants = $application->people->filter->isApplicant()->map(fn (Models\Person $person) => Applicant::fromPerson($person))->all();
        $this->creditProposalDisclosure = $application->creditProposalDisclosure;
        $this->tempFolderId = (int) (config('boxapi.temp_folder_id') ?? config('boxapi.folder_id'));
    }

    public function handle(Box $box, CreditProposalDisclosure $creditProposalDisclosure): void
    {
        if (! $this->application->target?->isAssister()) {
            $this->relationship = Relationship::firstWhere('Nodifi_Username__c', $this->application->owner?->username);
            $this->partner = Partner::find($this->relationship?->Partner__c);

            throw_unless($this->partner, DocumentGenerationFailed::noPartner($this->application));
        }

        throw_if(
            is_null($this->creditProposalDisclosure),
            DocumentGenerationFailed::noDocument(Models\CreditProposalDisclosure::class, $this->application)
        );

        $disclosure = $creditProposalDisclosure($this->creditProposalDisclosure);
        $disclosure->generate();
        Storage::put("CreditProposalDisclosure-{$this->application->guid}.docx", $disclosure->contents());
        $disclosure->convertToPDF("CreditProposalDisclosure-{$this->application->guid}");

        $this->creditProposalDisclosure->update([
            'sent_at' => Date::now(),
        ]);
    }
}
