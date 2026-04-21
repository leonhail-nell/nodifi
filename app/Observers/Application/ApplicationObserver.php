<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Actions\Applications\GenerateEnquiryReference;
use App\Actions\Applications\RecordStatusChange;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Crm\Actions\SendApplicationAssignedNotification;
use App\Models\Application\Application;
use App\MyCRM\Jobs\CreateEngagementForApplication;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ApplicationObserver
{
    public function __construct(
        private readonly GenerateEnquiryReference $generateEnquiryReference,
        private readonly SendApplicationAssignedNotification $sendApplicationAssignedNotification,
        private readonly RecordStatusChange $recordStatusChange,
    ) {}

    public function creating(Application $application): void
    {
        // Only generate a guid if one has not already been set
        $application->guid = blank($application->guid) ? Str::orderedUuid()->toString() : $application->guid;

        // Only generate an enquiry reference if one has not already been set
        if (blank($application->enquiry_reference)) {
            $application->enquiry_reference = $this->generateEnquiryReference->__invoke();
        }

        $application->status = ApplicationStatus::new();
        $application->stage = ApplicationStage::new();
    }

    public function created(Application $application): void
    {
        $this->recordStatusChange->__invoke($application);

        if (is_null($application->box)) {
            Log::info('Dispatching `CreateFoldersForApplication` job for `{application}` from `{class}`.', [
                'application' => $application->guid,
                'class' => self::class,
            ]);

            CreateFoldersForApplication::dispatch($application)->afterCommit();
        }

        if (filled($application->owner_user_id)) {
            $this->sendApplicationAssignedNotification->__invoke(
                application: $application,
                assignedBy: Auth::user(),
            );
        }
    }

    public function updated(Application $application): void
    {
        if ($application->wasChanged('status')) {
            $this->recordStatusChange->__invoke($application);
        }

        if ($application->isDirty(['status', 'stage'])) {
            $application->flowStatuses()->completed()->notb2c()->update([
                'completed' => 0,
            ]);
        }

        if ($application->isDirty() && $application->shouldUpdateNodifiCrm()) {
            SyncApplicationToNodifiCrm::dispatch($application)->afterCommit();
            SyncTRODataToNodifiCrm::dispatch($application)->afterCommit();
        }

        if ($application->isDirty(['credit_officer_user_id', 'owner_user_id'])) {
            $application->load(['people.privacyDisclosures']);
            $application->people->each(function ($person) {
                if ($person->privacyDisclosures->filter->isCurrent()->isNotEmpty()) {
                    $person->privacyDisclosure?->void();
                }
            });
        }

        if ($application->wasChanged('owner_user_id')) {
            $this->sendApplicationAssignedNotification->__invoke(
                application: $application,
                assignedBy: Auth::user(),
            );
        }
    }

    public function updating(Application $application): void
    {
        $application->name = $application->applicationName();

        if (
            $application->isDirty('status') &&
            $application->status?->isSubmitted() &&
            is_null($application->target)
        ) {
            $application->target = ApplicationTarget::lender();
        }

        if (
            $application->isDirty('status')
            && $application->status?->isClosedWon()
            && ! filled($application->settlement_date)
        ) {
            $application->settlement_date = filled($date = $application->loan?->estimated_settlement) && $date->lessThanOrEqualTo(Date::now())
                ? $date
                : Date::now()->toImmutable();
        }

        if (
            $application->isDirty('status')
            && $application->isClosed()
        ) {
            CreateEngagementForApplication::dispatch($application)->afterCommit();
        }
    }
}
