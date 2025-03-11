<?php

declare(strict_types=1);

namespace App\Data\Referral;

use App\Enums\ReferralHubs\ReferralLoanType;
use App\Enums\ReferralType;
use App\Enums\YesNo;
use App\Http\Requests\Pages\CreateTickFlickRequest;
use App\Leads\Enum\State;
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
            referredToId: $lmgafReferralHub?->id,
            referredById: $request->user()?->id,
            groupId: $request->input('group_id'),
            ownerId: $request->input('owner_user_id'),
            applicationType: ApplicationType::from($request->input('application_type')),
            loanType: LoanType::from($request->input('loan_type')),
            formType: Form::tickNFlick(),
            isForBusinessPurposes: YesNo::from($request->input('finance_for_business_purposes'))->toBoolean(),
            notes: $request->input('notes'),
            clientFirstName: $request->input('person_1_first_name'),
            clientLastName: $request->input('person_1_last_name'),
            clientEmail: $request->input('person_1_email'),
            clientMobile: $request->input('person_1_mobile'),
            clientOtherPhone: $request->input('person_1_other_phone'),
        );
    }

    public static function fromCreateReferralRequest(CreateReferralRequest $request, ReferralHub $referralHub): self
    {
        /** @var \App\User */
        $currentUser = $request->user();
        $isForBusiness = $request->boolean('isForBusiness') || $request->boolean('isNovatedLease');
        $isAssetFinance = $request->filled('loanPurpose');

        $loanType = match (true) {
            $request->boolean('isNovatedLease') => LoanType::novatedLease(),
            $isAssetFinance => LoanType::assetFinance(),
            default => LoanType::unsecured(),
        };

        return new self(
            groupId: $referralHub->trigger_assister_submission
                ? $currentUser->defaultGroup()->firstOrFail()->id
                : $referralHub->group->id,
            ownerId: $referralHub->trigger_assister_submission
                ? $currentUser->id
                : $referralHub->group->groupAppManagers()->first()->id,
            referredToId: $referralHub->id,
            referredById: $request->input('referredById', $currentUser->id),
            isForBusinessPurposes: $isForBusiness,
            loanAmount: Money::makeWhen($request->input('loanAmount')),
            applicationType: $isForBusiness
                ? ApplicationType::commercialCompany()
                : ApplicationType::consumerIndividual(),
            loanType: $loanType,
            formType: $request->enum('referralType', ReferralType::class) === ReferralType::CoPilot
                ? Form::afxCoPilot()
                : Form::afxTickFlick(),
            notes: $request->input('submissionNotes', ''),
            clientFirstName: $request->input('firstName'),
            clientLastName: $request->input('lastName'),
            clientEmail: $request->input('email'),
            clientMobile: $request->input('mobileNumber'),
            employerName: $request->input('employerName') ?? '',
            clientPermissionGiven: $request->boolean('hasClientsConsent'),
            purchase: $isAssetFinance
                ? Purchase::from($request->input('loanPurpose'))
                : null,
        );
    }

    public static function fromHubCreateReferralRequest(ReferralHubsRequests\CreateReferralRequest $request, User $referrer): self
    {
        $referralHub = ReferralHub::whereKey($request->input('referral_hub_id'))->firstOrFail();
        $referralType = $request->enum('referral_loan_type', ReferralLoanType::class) ?: ReferralLoanType::CommercialAsset;
        $isForBusiness = $referralType->toReferralHubLoanType()->isFinanceForBusiness();

        return new self(
            groupId: $referralHub->trigger_assister_submission
                ? $referrer->defaultGroup()->firstOrFail()->id
                : $referralHub->group->id,
            ownerId: $referralHub->trigger_assister_submission
                ? $referrer->id
                : $referralHub->group->groupAppManagers()->firstOrFail()->id,
            referredToId: $referralHub->id,
            referredById: $referrer->id,
            applicationType: $isForBusiness
                ? ApplicationType::commercialCompany()
                : ApplicationType::consumerIndividual(),
            loanType: $referralType->toReferralHubLoanType()->toLoanType(),
            formType: Form::afxTickFlick(),
            clientFirstName: $request->input('first_name'),
            clientLastName: $request->input('last_name'),
            clientEmail: $request->input('email'),
            clientMobile: $request->input('mobile'),
            clientOtherPhone: $request->input('other_phone'),
            clientState: $request->enum('state', State::class)?->value,
            clientPermissionGiven: $request->boolean('client_permission_given'),
            notes: $request->input('notes') ?: '',
            externalId: $request->input('external_id'),
            isForBusinessPurposes: $isForBusiness,
            loanAmount: Money::makeWhen($request->input('amount'))
        );
    }
}
