<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Enums\PortalAccountStatus;
use App\Data\Data;
use App\Enablement\Support\LoanDetails;
use App\Models\Application\Application;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class OrganisationIntroducerData extends Data
{
    public function __construct(
        public string $id,
        public string $organisationId,
        public string $organisationName,
        public string $introducerUserId,
        public ?PortalAccountStatus $portalAccountStatus,
        public string $name,
        public bool $isActive,
        public bool $isAfx,
        public int $numberOfReferrals,
        public Money $totalLending,
        public Money $totalCommissions,
        public ?IntroducerAgreementType $agreementType,
        public ?IntroducerCategory $introducerCategory,
        public string $introducerOtherCategory,
        public bool $isReferralPortalActive,
        /** @var string[] */
        public array $roles,
        public string $introducerEmail,
        public string $introducerPhone,
        public string $introducerPrimaryEmail,
        public string $introducerSecondaryEmail,
        public string $introducerBankAccountNumber,
        public string $introducerBankAccountBsb,
        public string $introducerBankAccountName,
        /** @var \App\Crm\Organisations\Data\Responses\OrganisationIntroducerContactRowData[] */
        public array $introducerContacts,
        /** @var \App\Crm\Data\Responses\ApplicationRowData[] */
        public array $applications,
        public int $totalApplications,
        /** @var \App\Crm\Organisations\Data\Responses\LoanRowData[] */
        public array $loans,
        public int $totalLoans,
        public CarbonInterface $createdAt,
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        $introducerGroup = $organisation
            ->introducerGroup
            ?->load([
                'users.individuals',
                'users.userSetting',
            ]);

        $brokerGroup = $organisation->owningBrokerGroup;

        $applications = filled($introducerGroup) ? Application::query()
            ->whereHas('referredBy', fn ($query) => $query->where('default_group_id', $introducerGroup->id))
            ->get() : collect();

        return new self(
            id: $introducerGroup?->id ?: '',
            organisationId: $organisation->id,
            organisationName: $organisation->display_name,
            introducerUserId: '',
            portalAccountStatus: null,
            name: $organisation->display_name,
            isActive: $introducerGroup?->active ?: false,
            isAfx: $organisation->introducer_agreement_type === IntroducerAgreementType::AFX,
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
            agreementType: $organisation->introducer_agreement_type,
            introducerCategory: $organisation->introducer_category,
            introducerOtherCategory: $organisation->introducer_other_category ?: '',
            isReferralPortalActive: $introducerGroup?->active ?: false,
            roles: [],
            introducerEmail: '',
            introducerPhone: '',
            introducerPrimaryEmail: $organisation->introducer_primary_email ?: '',
            introducerSecondaryEmail: $organisation->introducer_secondary_email ?: '',
            introducerBankAccountName: $organisation->introducer_bank_account_name ?: '',
            introducerBankAccountNumber: $organisation->introducer_bank_account_number ?: '',
            introducerBankAccountBsb: $organisation->introducer_bank_account_bsb ?: '',
            introducerContacts: $introducerGroup
                ?->users
                ->filter->isActiveIntroducer()
                ->map(fn ($user) => OrganisationIntroducerContactRowData::fromUser($user, $brokerGroup))
                ->sortBy->name
                ->values()
                ->all() ?: [],
            applications: $applications
                ->filter(fn (Application $application) => ! ($application->status?->isClosedWon() ?: false))
                ->sortByDesc->created_at
                ->take(5)
                ->values()
                ->map(ApplicationRowData::fromApplication(...))
                ->all(),
            totalApplications: $applications
                ->filter(fn (Application $application) => ! ($application->status?->isClosedWon() ?: false))
                ->count(),
            loans: $applications
                ->filter(fn (Application $application) => $application->status?->isClosedWon() ?: false)
                ->sortByDesc->created_at
                ->values()
                ->map(LoanRowData::fromApplication(...))
                ->all(),
            totalLoans: $applications
                ->filter(fn (Application $application) => $application->status?->isClosedWon() ?: false)
                ->count(),
            createdAt: $introducerGroup?->created_at ?: now(),
        );
    }

    public static function fromSoleTrader(Individual $individual): self
    {
        $introducerUser = $individual->introducerUsers->first();

        $defaultGroup = $introducerUser?->defaultGroupOrFail();

        $introducerGroup = $individual
            ->sole_trader_introducer_group
            ?->load([
                'users.individuals',
                'users.userSetting',
            ]);

        $applications = filled($introducerGroup) ? Application::query()
            ->whereHas('referredBy', fn ($query) => $query->where('default_group_id', $introducerGroup->id))
            ->get() : collect();

        $brokerGroup = $individual->owningBrokerGroup;

        return new self(
            id: $introducerGroup?->id ?: '',
            organisationId: $defaultGroup
                ?->introducerOrganisations
                ->first()
                ?->id ?: '',
            organisationName: $individual->legal_entity_name ?: '',
            introducerUserId: $introducerUser?->id ?: '',
            portalAccountStatus: $introducerUser ? PortalAccountStatus::fromUser($introducerUser, $brokerGroup) : null,
            name: $individual->display_name,
            isActive: $introducerGroup?->active ?: false,
            isAfx: $introducerGroup?->usesAfx() ?: false,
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
            agreementType: $individual->introducer_agreement_type,
            introducerCategory: $individual->introducer_category,
            introducerOtherCategory: $individual->introducer_other_category ?: '',
            isReferralPortalActive: $introducerGroup?->active ?: false,
            roles: collect([
                $introducerUser?->userSetting?->introducer ? 'Introducer' : '',
                $introducerUser?->userSetting?->introducer_support ? 'Support' : '',
            ])->filter()->values()->all(),
            introducerEmail: $introducerUser?->userSetting?->introducer_email ?: '',
            introducerPhone: $introducerUser?->userSetting?->introducer_phone?->value() ?: '',
            introducerPrimaryEmail: $individual->introducer_primary_email ?: '',
            introducerSecondaryEmail: $individual->introducer_secondary_email ?: '',
            introducerBankAccountName: $individual->introducer_bank_account_name ?: '',
            introducerBankAccountNumber: $individual->introducer_bank_account_number ?: '',
            introducerBankAccountBsb: $individual->introducer_bank_account_bsb ?: '',
            introducerContacts: $introducerGroup
                ?->users
                ->filter->isActiveIntroducer()
                ->map(fn ($user) => OrganisationIntroducerContactRowData::fromUser($user, $brokerGroup))
                ->sortBy->name
                ->values()
                ->all() ?: [],
            applications: $applications
                ->filter(fn (Application $application) => ! ($application->status?->isClosedWon() ?: false))
                ->sortByDesc->created_at
                ->take(5)
                ->values()
                ->map(ApplicationRowData::fromApplication(...))
                ->all(),
            totalApplications: $applications
                ->filter(fn (Application $application) => ! ($application->status?->isClosedWon() ?: false))
                ->count(),
            loans: $applications
                ->filter(fn (Application $application) => $application->status?->isClosedWon() ?: false)
                ->sortByDesc->created_at
                ->values()
                ->map(LoanRowData::fromApplication(...))
                ->all(),
            totalLoans: $applications
                ->filter(fn (Application $application) => $application->status?->isClosedWon() ?: false)
                ->count(),
            createdAt: $introducerGroup?->created_at ?: now(),
        );
    }
}
