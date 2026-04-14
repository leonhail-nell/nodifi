<?php

declare(strict_types=1);

namespace App\DataImport\Actions;

use App\DataImport\Concerns\ExtractsRowValues;
use App\DataImport\Data\DataImportResult;
use App\DataImport\Enums\ApplicationStage;
use App\DataImport\Enums\ApplicationStatus;
use App\DataImport\Enums\ApplicationType;
use App\DataImport\Enums\LoanType;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ClosedReason;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType as NodifiLoanType;
use App\User;
use Illuminate\Support\Collection;

final readonly class ImportApplications
{
    use ExtractsRowValues;

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @return Collection<string, Application> Keyed by external_reference
     */
    public function __invoke(
        Collection $rows,
        User $user,
        Group $group,
        DataImportResult $result,
    ): Collection {
        /** @var Collection<string, Application> */
        $applications = collect();

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            $externalReference = self::string($row, 'external_reference');

            if (blank($externalReference)) {
                $result->addError('Applications', $rowNumber, 'external_reference is required.');

                continue;
            }

            try {
                $applicationType = ApplicationType::fromLabel($row['type'] ?? null);
                $loanType = LoanType::toNodifi($row['loan_type'] ?? null) ?? NodifiLoanType::assetFinance();
                $ownerUserId = $this->resolveOwner($row['owner_email'] ?? null, $group) ?? $user->id;

                $application = Application::forceCreate([
                    'group_id' => $group->id,
                    'owner_user_id' => $ownerUserId,
                    'source_external_reference' => $externalReference,
                    'enquiry_reference' => self::string($row, 'enquiry_reference'),
                    'name' => self::string($row, 'name'),
                    'description' => self::string($row, 'description'),
                    'type' => $applicationType?->value,
                    'settlement_date' => self::date($row, 'settlement_date'),
                    'closed_date' => self::date($row, 'closed_date'),
                    'closed_reason' => ClosedReason::tryFrom(self::string($row, 'closed_reason') ?? ''),
                ]);

                // Set status/stage after create — the ApplicationObserver::creating
                // method forces status=new, so we override it here.
                $status = ApplicationStatus::toNodifiValue($row['status'] ?? null);
                $stage = ApplicationStage::toNodifiValue($row['stage'] ?? null);

                if (filled($status) || filled($stage)) {
                    $application->forceFill(array_filter([
                        'status' => $status,
                        'stage' => $stage,
                    ]))->save();
                }

                $this->attachLoan($application, $applicationType, $loanType, $row);

                $applications->put($externalReference, $application);
                $result->applicationsCreated++;
            } catch (\Throwable $e) {
                $result->addError('Applications', $rowNumber, "Failed to create application: {$e->getMessage()}");
            }
        }

        return $applications;
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function attachLoan(
        Application $application,
        ?ApplicationFormType $applicationType,
        NodifiLoanType $loanType,
        array $row,
    ): void {
        $loanKind = match ($applicationType) {
            ApplicationFormType::Business => Kinds\Loan::company(),
            default => Kinds\Loan::individual(),
        };

        $forBusinessPurposes = $applicationType === ApplicationFormType::Business
            || $applicationType === ApplicationFormType::Commercial;

        $loan = Loan::make()->forceFill([
            'kind_id' => (string) $loanKind,
            'finance_for_business_purposes' => YesNo::fromBooleanValue($forBusinessPurposes),
            'loan_type' => (string) $loanType,
            'quoted_naf' => self::float($row, 'loan_amount'),
            'quoted_term_months' => self::int($row, 'loan_term'),
            'quoted_balloon' => self::float($row, 'balloon_amount'),
            'lead_loan_amount' => self::float($row, 'loan_amount'),
        ]);

        $application->loan()->save($loan);
    }

    private function resolveOwner(?string $ownerEmail, Group $group): ?string
    {
        if (blank($ownerEmail)) {
            return null;
        }

        return $group->users()
            ->where('email', trim($ownerEmail))
            ->first()
            ?->id;
    }
}
