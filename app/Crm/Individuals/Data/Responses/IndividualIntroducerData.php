<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\PortalAccountStatus;
use App\Data\Data;
use App\Enablement\Support\LoanDetails;
use App\Models\Application\Application;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Crm\Individual;
use App\Nodifi\Money\Money;
use App\User;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualIntroducerData extends Data
{
    public function __construct(
        public string $id,
        public string $organisationId,
        public bool $isActive,
        public bool $isGroupActive,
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
        /** @var \App\Crm\Data\Responses\ApplicationRowData[] */
        public array $applications,
        public int $applicationsCount,
        /** @var \App\Crm\Individuals\Data\Responses\LoanRowData[] */
        public array $loans,
        public CarbonInterface $createdAt,
    ) {}

    public static function fromUser(User $introducerUser, Individual $individual): self
    {
        $group = $introducerUser->defaultGroupOrFail();

        $applications = $introducerUser->referredApplications;
        $notWonApplications = $applications->filter(fn (Application $application) => ! ($application->status?->isClosedWon() ?: false));

        return new self(
            id: $introducerUser->id,
            organisationId: $group
                ->introducerOrganisations
                ->first()
                ?->id ?: '',
            isActive: $introducerUser->isActiveIntroducer(),
            isGroupActive: $introducerUser->defaultGroupOrFail()->active,
            isAfx: $introducerUser->defaultGroup?->introducerOrganisationForBrokerGroup($individual->owningBrokerGroup)?->introducer_agreement_type === IntroducerAgreementType::AFX,
            isPrincipalAgreementHolder: $group
                ->destinationGroup
                ?->referralHub
                ?->agreements
                ->contains(fn (ReferralHubAgreement $agreement) => $agreement->executed_by_id === $introducerUser->id) ?: false,
            portalAccountStatus: PortalAccountStatus::fromUser($introducerUser, $individual->owningBrokerGroup),
            roles: collect([
                $introducerUser->userSetting?->introducer ? 'Introducer' : '',
                $introducerUser->userSetting?->introducer_support ? 'Support' : '',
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
            introducerEmail: $introducerUser->userSetting?->introducer_email ?: '',
            introducerPhone: $introducerUser->userSetting?->introducer_phone?->formatted() ?: '',
            applications: $notWonApplications
                ->sortByDesc->created_at
                ->take(5)
                ->values()
                ->map(ApplicationRowData::fromApplication(...))
                ->all(),
            applicationsCount: $notWonApplications->count(),
            loans: $applications
                ->filter(fn (Application $application) => $application->status?->isClosedWon() ?: false)
                ->sortByDesc->created_at
                ->values()
                ->map(LoanRowData::fromApplication(...))
                ->all(),
            createdAt: $introducerUser->created_at,
        );
    }
}
