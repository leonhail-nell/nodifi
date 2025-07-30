<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Data\Responses;

use App\Data\Data;
use App\Enums\ReferralType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralData extends Data
{
    public function __construct(
        public string $id,
        public string $applicationGuid,
        public ReferredToData $submittedTo,
        public ReferrerData $submittedBy,
        public ClientData $client,
        public string $employerName,
        public string $notes,
        public string $security,
        public ReferralType $referralType,
        public bool $isForBusiness,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public CarbonInterface $createdAt,
        public ?Money $proposedLoanAmount,
        public ?ApplicationStatus $status,
        public ?ApplicationStage $stage,
        public ?Money $referralCommission = null,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $isNovatedLease = LoanType::tryFromNull($application->lead?->loan_type)?->isNovatedLease() ?: false;

        $isForBusiness = YesNo::tryFromNull($application->lead?->finance_for_business_purposes
            ?? $application->loan?->finance_for_business_purposes)?->toBoolean()
            ?: false;

        return new static(
            id: $application->id,
            applicationGuid: $application->guid,
            submittedTo: filled($application->group?->referralHub)
                ? ReferredToData::fromReferralHub($application->group->referralHub)
                : ReferredToData::tryFromGroup($application->group),
            submittedBy: ReferrerData::fromUser($application->referredBy),
            client: ClientData::fromApplication($application),
            employerName: $application->lead?->employer_name ?: '',
            notes: $application->lead?->notes ?: '',
            security: Kind::find($application->lead?->purchase_1_kind)?->name ?: 'No',
            referralType: $application->referral_type,
            isForBusiness: $isForBusiness && ! $isNovatedLease,
            createdAt: $application->created_at,
            proposedLoanAmount: Money::makeWhen($application->lead?->purchase_1_purchase_price)
                ?: Money::makeWhen($application->loan?->sum_purchase_price),
            status: $application->status,
            stage: $application->stage,
            referralCommission: Money::makeWhen($application->loan?->actual_partner_split),
        );
    }
}
