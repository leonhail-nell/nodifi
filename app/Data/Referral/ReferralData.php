<?php

declare(strict_types=1);

namespace App\Data\Referral;

use App\Enums\ReferralHubs\ReferralLoanType;
use App\Enums\YesNo;
use App\Http\Requests\Pages\CreateTickFlickRequest;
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

final readonly class ReferralData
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

    public static function fromCreateTickFlickRequest(CreateTickFlickRequest $request): self
    {
        $lmgafReferralHub = ReferralHub::supportsCoPilot()
            ->first();

        return new self(
            groupId: $request->input('group_id'),
            ownerId: $request->input('owner_user_id'),
            applicationType: ApplicationType::from($request->input('application_type')),
            loanType: LoanType::from($request->input('loan_type')),
            formType: Form::tickNFlick(),
            clientFirstName: $request->input('person_1_first_name'),
            clientLastName: $request->input('person_1_last_name'),
            clientEmail: $request->input('person_1_email'),
            clientMobile: $request->input('person_1_mobile'),
            notes: $request->input('notes'),
            isForBusinessPurposes: YesNo::from($request->input('finance_for_business_purposes'))->toBoolean(),
            clientOtherPhone: $request->input('person_1_other_phone'),
            referredToId: $lmgafReferralHub?->id,
            referredById: $request->user()?->id,
        );
    }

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

        return new self(
            groupId: $referredToGroup->id,
            ownerId: $referredToOwnerId,
            applicationType: $isForBusiness
                ? ApplicationType::commercialCompany()
                : ApplicationType::consumerIndividual(),
            loanType: $loanType,
            formType: isIntroducerPortal()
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
}
