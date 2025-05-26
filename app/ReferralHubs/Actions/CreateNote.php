<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Note;
use App\NodifiCRM\Jobs\SyncNoteToNodifiCrm;
use App\User;

final readonly class CreateNote
{
    public function __invoke(Application $referral, User $creator, string $content, ?string $subject): Note
    {
        $note = $referral->brokerNotes()->create([
            'created_by_id' => $creator->id,
            'created_by_email' => $creator->email,
            'content' => $content,
            'subject' => $subject,
            'public' => true,
        ]);

        SyncNoteToNodifiCrm::dispatchIf(
            $this->shouldSyncNoteToNodifiCRM($referral, $creator),
            application: $referral,
            brokerNote: $note
        );

        return $note;
    }

    private function shouldSyncNoteToNodifiCRM(Application $referral, User $creator): bool
    {
        return $referral->group?->usesNodifiCrm()
             && $this->creatorIsNotReferralOwner($referral->group, $creator)
             && (filled($referral->source_external_reference) || filled($referral->lead?->nodifi_crm_reference));
    }

    private function creatorIsNotReferralOwner(Group $group, User $creator): bool
    {
        return $creator->default_group_id !== $group->id
             && $creator->groups()->where('id', $group->id)->doesntExist();
    }
}
