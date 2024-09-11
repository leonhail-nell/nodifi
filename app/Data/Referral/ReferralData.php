<?php

declare(strict_types=1);

namespace App\Data\Referral;

use App\Data\Data;
use App\Enums\ReferralType;
use App\Enums\YesNo;
use App\Http\Requests\Pages\CreateTickFlickRequest;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use App\PartnerPortal\Referrals\Http\Requests\CreateReferralRequest;

class ReferralData extends Data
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
        public ?string $clientOtherPhone = null,
        public ?bool $clientPermissionGiven = false,
        public ?string $employerName = '',
        public ?string $referredToId = null,
        public ?string $referredById = null,
        public ?Purchase $purchase = null,
        public ?Money $loanAmount = null,
    ) {}

    public static function fromCreateTickFlickRequest(CreateTickFlickRequest $request): self
    {
        $lmgafReferralHub = ReferralHub::triggerAssisterSubmission()
            ->supportsCoPilot()
            ->first();

        return new static(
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
        $isForBusiness = $request->boolean('isForBusiness');
        $isAssetFinance = $request->filled('loanPurpose');

        $loanType = match (true) {
            $request->boolean('isNovatedLease') => LoanType::novatedLease(),
            $isAssetFinance => LoanType::assetFinance(),
            default => LoanType::unsecured(),
        };
        $currentUser = $request->user();

        return new static(
            groupId: $referralHub->trigger_assister_submission
                ? $currentUser->default_group_id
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
}
