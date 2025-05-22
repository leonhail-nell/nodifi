<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Models\Application\Application;
use App\Models\Application\Note;
use App\User;

final readonly class CreateNote
{
    public function __invoke(Application $referral, User $creator, string $content, ?string $subject): Note
    {
        return $referral->brokerNotes()->create([
            'created_by_id' => $creator->id,
            'created_by_email' => $creator->email,
            'content' => $content,
            'subject' => $subject,
            'public' => true,
        ]);
    }
}
