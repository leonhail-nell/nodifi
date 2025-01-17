<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Data\MoneyData;
use App\Enablement\Enums\ComplianceDocumentType;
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
        public ?ApplicationTarget $target,
        public string $referralType,
        public string $referralNumber,
        public string $activeLender,
        public bool $edited,
        public ApplicationStatus $status,
        public ApplicationStage $stage,
        public ?ComplianceDocumentType $complianceDocumentType,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
        public ?DateTimeImmutable $archivedAt,
        public ?DateTimeImmutable $submittedToAssisterAt,
        public ?DateTimeImmutable $submittedToLenderAt,
        public ?DateTimeImmutable $settledAt,
        public MoneyData $totalAssetValue,
        public MoneyData $totalBorrowed,
        public MoneyData $totalOwing,
        public MoneyData $totalMonthlyExpenses,
        public MoneyData $totalMonthlyIncome,
        public MoneyData $totalMonthlySurplus,
        public string $notes,
        public ?DateTimeImmutable $actualEarlyPayoutDate,
        public ?Crm $crm,
        public ApplicationFormType $applicationFormType,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $assets = $application->assets()->whereNotOrphaned()->get();
        $liabilities = $application->liabilities()->whereNotOrphaned()->get();
        $expenses = $application->expenses()->whereNotOrphaned()->get();
        $incomes = $application->incomes()->whereNotOrphaned()->get()->reject->isPrevious();

        return new static(
            $application->id,
            $application->guid,
            $application->owner?->username ?: '',
            $application->owner?->first_name ?: '',
            $application->owner?->last_name ?: '',
            $application->owner?->name ?: '',
            $application->applicationName() ?: sprintf('Application #%s', $application->id),
            AppLoanType::tryFrom($application->appLoanType()),
            $application->type,
            $application->applicant_type,
            $application->isCommercial(),
            $application->target,
            $application->getSalesforceReferralTypeAttribute(),
            $application->getActiveAssisterSubmission()?->referralNumber ?: '',
            $application->getActiveLenderSubmission()?->lender?->slug ?: '',
            (bool) ($application->edited),
            $application->status ?: ApplicationStatus::draft(),
            $application->stage ?: ApplicationStage::active(),
            ComplianceDocumentType::fromApplication($application),
            $application->created_at,
            $application->updated_at,
            $application->archived_at,
            $application->submitted_to_assister_date,
            $application->submitted_to_lender_date,
            $application->settlement_date,
            MoneyData::from($assets->sum('asset_value')),
            MoneyData::from($liabilities->sum('amount_financed')),
            MoneyData::from($liabilities->sum('amount_owing')),
            MoneyData::from(SumOfExpenses::make($expenses)->monthlyTotalExpenses()),
            MoneyData::from($incomes->sum('net_monthly_amount')),
            MoneyData::from(
                Money::make($incomes->sum('net_monthly_amount'))
                    ->minus(SumOfExpenses::make($expenses)->monthlyTotalExpenses())
                    ->toFloat()
            ),
            $application->notes ?: '',
            $application->actual_early_payout_date ?: null,
            $application->group?->crm,
            $application->application_form_type ?? ApplicationFormType::Individual,
        );
    }
}
