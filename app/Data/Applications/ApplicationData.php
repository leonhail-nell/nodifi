<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Enablement\DirectIntegrations\Actions\ResolveSupportedDirectIntegrations;
use App\Enablement\Enums\ComplianceDocumentType;
use App\Enablement\Enums\CoPilotStatus;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ClosedReason;
use App\Enums\Applications\ProductType;
use App\Enums\Crm;
use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\AppLoanType;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\SumOfExpenses;
use App\User;
use Carbon\CarbonInterface;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicationData extends Data
{
    public function __construct(
        public string $id,
        public string $guid,
        public string $enquiryReference,
        public string $ownerUsername,
        public string $ownerFirstName,
        public string $ownerLastName,
        public string $ownerName,
        public string $ownerId,
        public string $name,
        public ?string $description,
        public ?AppLoanType $type,
        public ?ApplicationType $applicationType,
        public ?ApplicantType $applicantType,
        public ?ProductType $productType,
        public bool $isCommercial,
        public bool $isCoPilot,
        public bool $factFindLocked,
        public bool $showFactFind,
        public ?ApplicationTarget $target,
        public string $referralType,
        public string $referralNumber,
        public string $activeLender,
        public bool $edited,
        public bool $locked,
        public bool $closed,
        public ApplicationStatus $status,
        public ApplicationStage $stage,
        public ?ClosedReason $closedReason,
        public ?CoPilotStatus $coPilotStatus,
        public ?ComplianceDocumentType $complianceDocumentType,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
        public ?DateTimeImmutable $archivedAt,
        public ?DateTimeImmutable $submittedToAssisterAt,
        public ?DateTimeImmutable $submittedToLenderAt,
        public ?DateTimeImmutable $approvedAt,
        public ?DateTimeImmutable $settledAt,
        public ?DateTimeImmutable $closedAt,
        public Money $totalAssetValue,
        public Money $totalBorrowed,
        public Money $totalOwing,
        public Money $totalMonthlyExpenses,
        public Money $totalMonthlyIncome,
        public Money $totalMonthlySurplus,
        public string $notes,
        public ?CarbonInterface $actualEarlyPayoutDate,
        public ?Crm $crm,
        public ApplicationFormType $applicationFormType,
        public bool $isDirectSubmissionSupported,
        public bool $hasLenderSubmissions,
        public ?IntroducerDetailsData $introducerDetails = null,
        public ?ApplicationUserContext $applicationUserContext = null,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $assets = $application->assets()->whereNotOrphaned()->get();
        $liabilities = $application->liabilities()->whereNotOrphaned()->get();
        $expenses = $application->expenses()->whereNotOrphaned()->get();
        $incomes = $application->incomes()->whereNotOrphaned()->get()->reject->isPrevious();

        return new self(
            $application->id,
            $application->guid ?: '',
            $application->enquiry_reference ?: '',
            $application->owner?->username ?: '',
            $application->owner?->first_name ?: '',
            $application->owner?->last_name ?: '',
            $application->owner?->name ?: '',
            $application->owner?->id ?: '',
            $application->applicationName() ?: sprintf('Application #%s', $application->id),
            $application->description,
            AppLoanType::tryFrom($application->appLoanType()),
            $application->type,
            $application->applicant_type,
            $application->loan?->product_type ?: ProductType::defaultForApplication($application),
            $application->isCommercial(),
            $application->isCoPilot(),
            $application->fact_find_locked,
            $application->users()->wherePivot('fact_find_enabled', true)->exists(),
            $application->target,
            $application->getSalesforceReferralTypeAttribute(),
            $application->getActiveAssisterSubmission()?->external_reference ?: '',
            $application->getActiveLenderSubmission()?->lender?->slug ?: '',
            (bool) ($application->edited),
            $application->isLocked(),
            $application->isClosed(),
            $application->status ?: ApplicationStatus::draft(),
            $application->stage ?: ApplicationStage::active(),
            $application->closed_reason,
            CoPilotStatus::fromApplicationStatus($application->status ?: ApplicationStatus::draft()),
            ComplianceDocumentType::fromApplication($application),
            $application->created_at,
            $application->updated_at,
            $application->archived_at,
            $application->submitted_to_assister_date,
            $application->submitted_to_lender_date,
            $application->approval_date,
            $application->settlement_date,
            $application->closed_date,
            Money::make($assets->sum('asset_value')),
            Money::make($liabilities->sum('amount_financed')),
            Money::make($liabilities->sum('amount_owing')),
            Money::make(SumOfExpenses::make($expenses)->monthlyTotalExpenses()),
            Money::make($incomes->sum('net_monthly_amount')),
            Money::make($incomes->sum('net_monthly_amount'))
                ->minus(SumOfExpenses::make($expenses)->monthlyTotalExpenses()),
            $application->notes ?: '',
            $application->actual_early_payout_date ?: null,
            $application->group?->crm,
            $application->application_form_type ?? ApplicationFormType::Individual,
            collect((new ResolveSupportedDirectIntegrations())->__invoke())
                ->contains->isSupportedBy($application),
            $application->lenderSubmissions()->exists(),
            IntroducerDetailsData::tryFromApplication($application),
        );
    }

    public static function fromApplicationAndUser(Application $application, User $user): self
    {
        return static::fromApplication($application)->withUserContext($application, $user);
    }

    private function withUserContext(Application $application, User $user): self
    {
        return new self(
            id: $this->id,
            guid: $this->guid,
            enquiryReference: $this->enquiryReference,
            ownerUsername: $this->ownerUsername,
            ownerFirstName: $this->ownerFirstName,
            ownerLastName: $this->ownerLastName,
            ownerName: $this->ownerName,
            ownerId: $this->ownerId,
            name: $this->name,
            description: $this->description,
            type: $this->type,
            applicationType: $this->applicationType,
            applicantType: $this->applicantType,
            productType: $this->productType,
            isCommercial: $this->isCommercial,
            isCoPilot: $this->isCoPilot,
            factFindLocked: $this->factFindLocked,
            showFactFind: $this->showFactFind,
            target: $this->target,
            referralType: $this->referralType,
            referralNumber: $this->referralNumber,
            activeLender: $this->activeLender,
            edited: $this->edited,
            locked: $this->locked,
            closed: $this->closed,
            status: $this->status,
            stage: $this->stage,
            closedReason: $this->closedReason,
            coPilotStatus: $this->coPilotStatus,
            complianceDocumentType: $this->complianceDocumentType,
            createdAt: $this->createdAt,
            updatedAt: $this->updatedAt,
            archivedAt: $this->archivedAt,
            submittedToAssisterAt: $this->submittedToAssisterAt,
            submittedToLenderAt: $this->submittedToLenderAt,
            approvedAt: $this->approvedAt,
            settledAt: $this->settledAt,
            closedAt: $this->closedAt,
            totalAssetValue: $this->totalAssetValue,
            totalBorrowed: $this->totalBorrowed,
            totalOwing: $this->totalOwing,
            totalMonthlyExpenses: $this->totalMonthlyExpenses,
            totalMonthlyIncome: $this->totalMonthlyIncome,
            totalMonthlySurplus: $this->totalMonthlySurplus,
            notes: $this->notes,
            actualEarlyPayoutDate: $this->actualEarlyPayoutDate,
            crm: $this->crm,
            applicationFormType: $this->applicationFormType,
            isDirectSubmissionSupported: $this->isDirectSubmissionSupported,
            hasLenderSubmissions: $this->hasLenderSubmissions,
            introducerDetails: $this->introducerDetails,
            applicationUserContext: ApplicationUserContext::fromApplicationAndUser($application, $user),
        );
    }
}
