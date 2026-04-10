<?php

declare(strict_types=1);

namespace App\Data\Referral;

use App\Enums\ReferralHubs\ReferralLoanType;
use App\IntroducerApi\Http\Requests\CreateIntroducerReferralRequest;
use App\Leads\Enum\State;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use App\PartnerPortal\Referrals\Http\Requests\CreateReferralRequest;
use App\ReferralHubs\Http\Requests as ReferralHubsRequests;
use App\User;

final class ReferralData
{
    public function __construct(
        public string $groupId,
        public string $ownerId,
        public ApplicationType $applicationType,
        public LoanType $loanType,
        public Form $formType,
        public string $clientFirstName,
        public string $clientLastName,
        public string $clientEmail,
        public string $clientMobile,
        public string $notes,
        public bool $isForBusinessPurposes,
        public ?string $clientState = '',
        public ?string $clientOtherPhone = null,
        public ?bool $clientPermissionGiven = false,
        public ?string $employerName = '',
        public ?string $externalId = null,
        public ?string $referredToId = null,
        public ?string $referredById = null,
        public ?Purchase $purchase = null,
        public ?Money $loanAmount = null,
    ) {}

    public static function fromCreateReferralRequest(CreateReferralRequest $request, Group $referredToGroup): self
    {
        $currentUser = $request->authenticatedUser();
        $isForBusiness = $request->boolean('isForBusiness') || $request->boolean('isNovatedLease');
        $isAssetFinance = $request->filled('loanPurpose');
        $referredToOwnerId = $referredToGroup->groupAppManagers()->firstOrFail()->id;

        $loanType = match (true) {
            $request->boolean('isNovatedLease') => LoanType::novatedLease(),
            $isAssetFinance => LoanType::assetFinance(),
            default => LoanType::unsecured(),
        };

        // This referral is sent from an private referrer if it comes from
        // the private introducer portal, or has manually given a group
        // that uses the private introducer portal.
        $isPrivateIntroducer = isIntroducerPortal()
            || Group::find($request->string('groupId')->value())?->usesPartnerPortal();

        return new self(
            groupId: $referredToGroup->id,
            ownerId: $referredToOwnerId,
            applicationType: $isForBusiness
                ? ApplicationType::commercialCompany()
                : ApplicationType::consumerIndividual(),
            loanType: $loanType,
            formType: $isPrivateIntroducer
                ? Form::introducerPortalTickFlick()
                : Form::afxTickFlick(),
            clientFirstName: $request->input('firstName'),
            clientLastName: $request->input('lastName'),
            clientEmail: $request->input('email'),
            clientMobile: $request->input('mobileNumber'),
            notes: $request->input('submissionNotes', ''),
            isForBusinessPurposes: $isForBusiness,
            clientPermissionGiven: $request->boolean('hasClientsConsent'),
            employerName: $request->input('employerName') ?? '',
            referredToId: $referredToGroup->referralHub?->id,
            referredById: $request->input('referredById', $currentUser->id),
            purchase: $isAssetFinance
                ? Purchase::from($request->input('loanPurpose'))
                : null,
            loanAmount: Money::makeWhen($request->input('loanAmount')),
        );
    }

    public static function fromCreateIntroducerReferralRequest(
        CreateIntroducerReferralRequest $request,
    ): self {
        $referralType = $request->enum('referralLoanType', ReferralLoanType::class, ReferralLoanType::ConsumerAsset);
        $isForBusiness = $referralType->toReferralHubLoanType()->isFinanceForBusiness();

        return new self(
            groupId: '',
            ownerId: '',
            applicationType: $isForBusiness
                ? ApplicationType::commercialCompany()
                : ApplicationType::consumerIndividual(),
            loanType: $referralType->toReferralHubLoanType()->toLoanType(),
            formType: Form::introducerPortalTickFlick(),
            clientFirstName: $request->validated('firstName'),
            clientLastName: $request->validated('lastName'),
            clientEmail: $request->validated('email'),
            clientMobile: $request->validated('mobile'),
            notes: $request->validated('notes') ?: '',
            isForBusinessPurposes: $isForBusiness,
            clientState: $request->enum('state', State::class)?->value,
            clientOtherPhone: $request->validated('phone'),
            clientPermissionGiven: $request->boolean('clientPermissionGiven'),
            externalId: $request->validated('externalId'),
            loanAmount: Money::makeWhen($request->validated('amount')),
        );
    }

    public static function fromHubCreateReferralRequest(ReferralHubsRequests\CreateReferralRequest $request, User $referrer): self
    {
        $referralHub = ReferralHub::whereKey($request->input('referral_hub_id'))->firstOrFail();
        $referralType = $request->enum('referral_loan_type', ReferralLoanType::class) ?: ReferralLoanType::CommercialAsset;
        $isForBusiness = $referralType->toReferralHubLoanType()->isFinanceForBusiness();

        return new self(
            groupId: $referralHub->group->id,
            ownerId: $referralHub->group->groupAppManagers()->firstOrFail()->id,
            applicationType: $isForBusiness
                ? ApplicationType::commercialCompany()
                : ApplicationType::consumerIndividual(),
            loanType: $referralType->toReferralHubLoanType()->toLoanType(),
            formType: Form::afxTickFlick(),
            clientFirstName: $request->input('first_name'),
            clientLastName: $request->input('last_name'),
            clientEmail: $request->input('email'),
            clientMobile: $request->input('mobile'),
            notes: $request->input('notes') ?: '',
            isForBusinessPurposes: $isForBusiness,
            clientState: $request->enum('state', State::class)?->value,
            clientOtherPhone: $request->input('other_phone'),
            clientPermissionGiven: $request->boolean('client_permission_given'),
            externalId: $request->input('external_id'),
            referredToId: $referralHub->id,
            referredById: $referrer->id,
            loanAmount: Money::makeWhen($request->input('amount'))
        );
    }

    public function fromIntroducer(User $referrer): self
    {
        $this->referredById = $referrer->id;

        return $this;
    }

    public function toGroup(Group $destinationGroup): self
    {
        $this->groupId = $destinationGroup->id;
        $this->ownerId = $destinationGroup->groupAppManagers()->firstOrFail()->id;
        $this->referredToId = $destinationGroup->referralHub?->id;

        return $this;
    }
}
