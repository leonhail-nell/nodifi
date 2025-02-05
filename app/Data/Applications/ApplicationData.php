<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Enablement\Enums\ComplianceDocumentType;
use App\Enablement\Enums\CoPilotStatus;
use App\Enums\Applications\ApplicationFormType;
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
        public string $ownerUsername,
        public string $ownerFirstName,
        public string $ownerLastName,
        public string $ownerName,
        public string $name,
        public ?AppLoanType $type,
        public ?ApplicationType $applicationType,
        public ?ApplicantType $applicantType,
        public bool $isCommercial,
        public bool $isCoPilot,
        public ?ApplicationTarget $target,
        public string $referralType,
        public string $referralNumber,
        public string $activeLender,
        public bool $edited,
        public bool $locked,
        public ApplicationStatus $status,
        public ApplicationStage $stage,
        public ?CoPilotStatus $coPilotStatus,
        public ?ComplianceDocumentType $complianceDocumentType,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
        public ?DateTimeImmutable $archivedAt,
        public ?DateTimeImmutable $submittedToAssisterAt,
        public ?DateTimeImmutable $submittedToLenderAt,
        public ?DateTimeImmutable $settledAt,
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
            $application->owner?->username ?: '',
            $application->owner?->first_name ?: '',
            $application->owner?->last_name ?: '',
            $application->owner?->name ?: '',
            $application->applicationName() ?: sprintf('Application #%s', $application->id),
            AppLoanType::tryFrom($application->appLoanType()),
            $application->type,
            $application->applicant_type,
            $application->isCommercial(),
            $application->isCoPilot(),
            $application->target,
            $application->getSalesforceReferralTypeAttribute(),
            $application->getActiveAssisterSubmission()?->external_reference ?: '',
            $application->getActiveLenderSubmission()?->lender?->slug ?: '',
            (bool) ($application->edited),
            $application->isLocked(),
            $application->status ?: ApplicationStatus::draft(),
            $application->stage ?: ApplicationStage::active(),
            CoPilotStatus::fromApplicationStatus($application->status ?: ApplicationStatus::draft()),
            ComplianceDocumentType::fromApplication($application),
            $application->created_at,
            $application->updated_at,
            $application->archived_at,
            $application->submitted_to_assister_date,
            $application->submitted_to_lender_date,
            $application->settlement_date,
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
        );
    }

    public static function fromApplicationAndUser(Application $application, User $user): self
    {
        $assets = $application->assets()->whereNotOrphaned()->get();
        $liabilities = $application->liabilities()->whereNotOrphaned()->get();
        $expenses = $application->expenses()->whereNotOrphaned()->get();
        $incomes = $application->incomes()->whereNotOrphaned()->get()->reject->isPrevious();

        return new self(
            id: $application->id,
            guid: $application->guid ?: '',
            ownerUsername: $application->owner?->username ?: '',
            ownerFirstName: $application->owner?->first_name ?: '',
            ownerLastName: $application->owner?->last_name ?: '',
            ownerName: $application->owner?->name ?: '',
            name: $application->applicationName() ?: sprintf('Application #%s', $application->id),
            type: AppLoanType::tryFrom($application->appLoanType()),
            applicationType: $application->type,
            applicantType: $application->applicant_type,
            isCommercial: $application->isCommercial(),
            isCoPilot: $application->isCoPilot(),
            target: $application->target,
            referralType: $application->getSalesforceReferralTypeAttribute(),
            referralNumber: $application->getActiveAssisterSubmission()?->external_reference ?: '',
            activeLender: $application->getActiveLenderSubmission()?->lender?->slug ?: '',
            edited: (bool) ($application->edited),
            locked: $application->isLocked(),
            status: $application->status ?: ApplicationStatus::draft(),
            stage: $application->stage ?: ApplicationStage::active(),
            coPilotStatus: CoPilotStatus::fromApplicationStatus($application->status ?: ApplicationStatus::draft()),
            complianceDocumentType: ComplianceDocumentType::fromApplication($application),
            createdAt: $application->created_at,
            updatedAt: $application->updated_at,
            archivedAt: $application->archived_at,
            submittedToAssisterAt: $application->submitted_to_assister_date,
            submittedToLenderAt: $application->submitted_to_lender_date,
            settledAt: $application->settlement_date,
            totalAssetValue: Money::make($assets->sum('asset_value')),
            totalBorrowed: Money::make($liabilities->sum('amount_financed')),
            totalOwing: Money::make($liabilities->sum('amount_owing')),
            totalMonthlyExpenses: Money::make(SumOfExpenses::make($expenses)->monthlyTotalExpenses()),
            totalMonthlyIncome: Money::make($incomes->sum('net_monthly_amount')),
            totalMonthlySurplus: Money::make($incomes->sum('net_monthly_amount'))
                ->minus(SumOfExpenses::make($expenses)->monthlyTotalExpenses()),
            notes: $application->notes ?: '',
            actualEarlyPayoutDate: $application->actual_early_payout_date ?: null,
            crm: $application->group?->crm,
            applicationFormType: $application->application_form_type ?? ApplicationFormType::Individual,
            applicationUserContext: ApplicationUserContext::fromApplicationAndUser($application, $user),
        );
    }
}
