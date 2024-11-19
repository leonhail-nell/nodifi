<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class DocumentDataViaMyCRM
{
    public function resolve(?User $user): bool
    {
        return $user?->userSetting?->can_use_document_data_via_mycrm || config('features.document_data_via_mycrm.enabled');
    }
}
