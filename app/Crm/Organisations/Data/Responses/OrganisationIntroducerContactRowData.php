<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Data\Data;
use App\User;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class OrganisationIntroducerContactRowData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public array $roles,
        public string $phone,
        public string $email,
        public int $numberOfReferrals,
        public ?CarbonInterface $lastReferralDate,
    ) {}

    public static function fromUser(User $user): self
    {
        return new self(
            id: $user->id,
            name: $user->name ?: '',
            roles: collect([
                $user->userSetting?->introducer ? 'Introducer' : '',
                $user->userSetting?->introducer_support ? 'Support' : '',
            ])->filter()->values()->all(),
            phone: $user->userSetting?->introducer_phone ?: '',
            email: $user->userSetting?->introducer_email ?: '',
            numberOfReferrals: $user
                ->referredApplications()
                ->count(),
            lastReferralDate: $user
                ->referredApplications()
                ->latest()
                ->first()
                ?->created_at,
        );
    }
}
