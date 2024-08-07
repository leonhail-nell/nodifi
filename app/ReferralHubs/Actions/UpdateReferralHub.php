<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Models\Application\ReferralHub;
use App\User;
use Illuminate\Support\Facades\Gate;

class UpdateReferralHub
{
    public function __invoke(
        ReferralHub $referralHub,
        User $user,
        ?string $description,
        ?string $phone,
        ?string $email,
        bool $available,
    ): ReferralHub {
        Gate::forUser($user)
            ->authorize('view-owned', ReferralHub::class);

        $referralHub->update([
            'description' => $description ?? '',
            'phone' => $phone,
            'email' => $email,
            'available' => $available,
        ]);

        return $referralHub->fresh();
    }
}
