<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Crm\Enums\PortalAccountStatus;
use App\Data\Data;
use App\Enablement\Support\LoanDetails;
use App\Models\Application\Application;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Money\Money;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualIntroducerData extends Data
{
    public function __construct(
        public string $id,
        public bool $isActive,
        public bool $isAfx,
        public bool $isPrincipalAgreementHolder,
        public PortalAccountStatus $portalAccountStatus,
        /** @var string[] */
        public array $roles,
        public int $numberOfReferrals,
        public Money $totalLending,
        public Money $totalCommissions,
        public string $organisationName,
        public string $introducerEmail,
        public string $introducerPhone,
        /** @var \App\Crm\Individuals\Data\Responses\ApplicationRowData[] */
        public array $applications,
        /** @var \App\Crm\Individuals\Data\Responses\LoanRowData[] */
        public array $loans,
    ) {}

    public static function fromUser(User $user): self
    {
        $group = $user->defaultGroupOrFail();

        $applications = $user->referredApplications;

        return new self(
            id: $user->id,
            isActive: $user->active && $group->active,
            isAfx: $group->usesAfx(),
            isPrincipalAgreementHolder: $group
                ->destinationGroup
                ?->referralHub
                ?->agreements
                ->contains(fn (ReferralHubAgreement $agreement) => $agreement->executed_by_id === $user->id) ?: false,
            portalAccountStatus: PortalAccountStatus::fromUser($user),
            roles: collect([
                $user->userSetting?->introducer ? 'Introducer' : '',
                $user->userSetting?->introducer_support ? 'Support' : '',
            ])->filter()->values()->all(),
            numberOfReferrals: $applications->count() ?: 0,
            totalLending: $applications
                ->filter(fn (Application $application) => $application->status?->isClosedWon() ?: false)
                ->values()
                ->map(fn (Application $application) => LoanDetails::fromApplication($application)->amountFinanced())
                ->reduce(fn (Money $carry, Money $loan) => $carry->add($loan), new Money()),
            totalCommissions: $applications
                ->filter(fn (Application $application) => $application->status?->isClosedWon() ?: false)
                ->values()
                ->map(fn (Application $application) => $application->loan?->total_commissions ?: Money::make(0))
                ->reduce(fn (Money $carry, Money $loan) => $carry->add($loan), new Money()),
            organisationName: $group
                ->introducerOrganisations
                ->first()
                ?->display_name ?: '',
            introducerEmail: $user->userSetting?->introducer_email ?: '',
            introducerPhone: $user->userSetting?->introducer_phone ?: '',
            applications: $applications
                ->filter(fn (Application $application) => ! ($application->status?->isClosedWon() ?: false))
                ->sortByDesc->created_at
                ->values()
                ->map(ApplicationRowData::fromApplication(...))
                ->all(),
            loans: $applications
                ->filter(fn (Application $application) => $application->status?->isClosedWon() ?: false)
                ->sortByDesc->created_at
                ->values()
                ->map(LoanRowData::fromApplication(...))
                ->all(),
        );
    }
}
