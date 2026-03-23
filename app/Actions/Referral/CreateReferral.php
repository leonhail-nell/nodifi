<?php

declare(strict_types=1);

namespace App\Actions\Referral;

use App\Crm\Actions\CreateCrmEntitiesForReferralHub;
use App\Data\Referral\ReferralData;
use App\Enums\YesNo;
use App\Events\Application\Created;
use App\Events\Lead\Created as LeadCreated;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Models\Application\ReferralHub;
use App\PartnerPortal\Referrals\Jobs\UploadReferralFilesToBox;
use App\User;
use Illuminate\Http\UploadedFile;

final readonly class CreateReferral
{
    public function __construct(
        private CreateCrmEntitiesForReferralHub $createCrmEntitiesForReferralHub,
    ) {}

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>|null  $files
     */
    public function __invoke(ReferralData $referralData, ?array $files = null): Application
    {
        $application = Application::forceCreate([
            'group_id' => $referralData->groupId,
            'owner_user_id' => $referralData->ownerId,
            'referred_by_id' => $referralData->referredById,
            'referred_to_id' => $referralData->referredToId,
        ]);

        /** @var \App\Models\Application\Lead */
        $lead = $application->leads()->forceCreate([
            'application_id' => $application->id,
            'application_type' => $referralData->applicationType,
            'loan_type' => $referralData->loanType,
            'source' => $referralData->formType->toLeadSource(),
            'form' => $referralData->formType,
            'form_version' => 1,
            'finance_for_business_purposes' => YesNo::fromBooleanValue($referralData->isForBusinessPurposes)->value,
            'person_1_first_name' => $referralData->clientFirstName,
            'person_1_last_name' => $referralData->clientLastName,
            'person_1_email' => $referralData->clientEmail,
            'person_1_mobile' => $referralData->clientMobile,
            'person_1_other_phone' => $referralData->clientOtherPhone,
            'person_1_address_1_state' => $referralData->clientState,
            'purchase_1_purchase_price' => $referralData->loanAmount?->toFloat(),
            'purchase_1_kind' => $referralData->purchase?->value,
            'external_id' => $referralData->externalId,
            'notes' => $this->buildNotes($referralData->notes, $files),
            'employer_name' => $referralData->employerName,
            'client_permission_given' => $referralData->clientPermissionGiven,
        ]);

        event(new Created($application));
        event(new LeadCreated($lead));

        $this->manageCrmEntities(
            $referralData->referredById,
            $referralData->referredToId
        );

        $this->processFiles($files, $lead);

        return $application->refresh();
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>|null  $files
     */
    private function buildNotes(string $notes, ?array $files): string
    {
        if (blank($files)) {
            return $notes;
        }

        $fileCount = count($files);
        $fileMessage = $fileCount === 1
            ? '1 file has been included with this referral; these are available within Documents > Referral Files.'
            : "{$fileCount} files have been included with this referral; these are available within Documents > Referral Files.";

        return filled($notes)
            ? $notes."\n\n".$fileMessage
            : $fileMessage;
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>|null  $files
     */
    private function processFiles(?array $files, Lead $lead): void
    {
        if (blank($files)) {
            return;
        }

        collect($files)->each(fn (UploadedFile $file) => $lead->storeFile($file));

        UploadReferralFilesToBox::dispatch($lead);
    }

    private function manageCrmEntities(
        ?string $referredById,
        ?string $referredToId,
    ): void {
        if (
            blank($user = User::find($referredById))
            || blank($referralHub = ReferralHub::find($referredToId))
        ) {
            return;
        }

        $this->createCrmEntitiesForReferralHub->__invoke(
            referrer: $user,
            referralHub: $referralHub,
        );
    }
}
