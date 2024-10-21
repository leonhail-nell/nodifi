<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Events\Lead\Created;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DetailedComment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AssociateLead extends LixiAction
{
    private PersonApplicant|CompanyApplicant|TrustApplicant|null $applicant;

    public function execute(): void
    {
        $referralHub = $this->traveler->getReferralHub();

        // As the introducer is currently not coming through correctly we need to check if the referral hub is set also to determine if this is a referral.
        if (is_null(($application = $this->traveler->getPackage()->application())->salesChannel?->introducer) && is_null($referralHub)) {
            return;
        }

        // If the introducerID is missing at this point, this is not a Tick and Flick.
        // No need to proceed with associating a lead as this is a full application.
        if (is_null($referralHub) && is_null($application->salesChannel->introducer->introducerID)) {
            return;
        }

        /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant|\App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant|\App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant|null */
        $this->applicant = collect([
            ...($application->personApplicant ?: []),
            ...($application->companyApplicant ?: []),
            ...($application->trustApplicant ?: []),
        ])->flatten(1)->first();

        if ($this->leadDetailsMissing()) {
            // Given this is a Tick and Flick, if there is no applicant, there is nothing to store.
            $this->traveler->getApplication()->delete();

            if (is_null($this->applicant)) {
                throw ValidationException::withMessages([
                    'lixi.Package.Content.Application.PersonApplicant' => 'The lixi.Package.Content.Application.PersonApplicant is required when lixi.Package.Content.Application.CompanyApplicant and lixi.Package.Content.Application.TrustApplicant are missing.',
                    'lixi.Package.Content.Application.CompanyApplicant' => 'The lixi.Package.Content.Application.CompanyApplicant is required when lixi.Package.Content.Application.PersonApplicant and lixi.Package.Content.Application.TrustApplicant are missing.',
                    'lixi.Package.Content.Application.TrustApplicant' => 'The lixi.Package.Content.Application.TrustApplicant is required when lixi.Package.Content.Application.PersonApplicant lixi.Package.Content.Application.CompanyApplicant are missing.',
                ]);
            }

            $key = sprintf('lixi.Package.Content.Application.%s', class_basename($this->applicant));

            throw ValidationException::withMessages([
                $key => "The {$key} requires a valid name, mobile, and email address.",
            ]);
        }

        $loanType = ReferralHubLoanType::tryFromName($this->request->input('loans.loanType') ?: '');

        tap($this->traveler->getApplication()->leads()->create([
            'application_type' => $this->leadApplicationType(),
            'loan_type' => $this->getLoanType($loanType)->value,
            'form' => (string) $this->getReferralType(),
            'form_version' => 1,
            'finance_for_business_purposes' => $this->isFinanceForBusinessPurposes($loanType) ? 'Yes' : 'No',
            'person_1_first_name' => $this->applicant->contactFirstName(),
            'person_1_last_name' => $this->applicant->contactLastName(),
            'person_1_email' => $this->applicant->contactEmail(),
            'person_1_mobile' => $this->applicant->contactMobile(),
            'person_1_other_phone' => $this->applicant->contactOther(),
            'person_1_part' => $this->applicant->isBusiness() ? Part::director()->value : Part::applicant()->value,
            'purchase_1_purchase_price' => collect(
                $this->getPackage()->application()->loanDetails
            )->sum('amountRequested') ?: null,
            'notes' => $this->leadNotes() ?: null,
        ]), fn (Lead $lead) => Created::dispatch($lead));
    }

    protected function leadDetailsMissing(): bool
    {
        return match (true) {
            is_null($this->applicant) => true,
            $this->contactDetailsMissing() => true,
            default => false
        };
    }

    protected function contactEmailMissing(): bool
    {
        if (is_null($this->applicant?->contactEmail())) {
            return true;
        }

        return filter_var($this->applicant->contactEmail(), FILTER_VALIDATE_EMAIL) === false;
    }

    protected function contactMobileMissing(): bool
    {
        if (is_null($this->applicant?->contactMobile())) {
            return true;
        }

        return Str::of($this->applicant->contactMobile())->toMobileNumber()->length() !== 10;
    }

    protected function phoneMissing(?string $phone): bool
    {
        if (is_null($phone)) {
            return true;
        }

        return Str::of($phone)->toAustralianPhoneNumber(disallowMobile: false)->length() !== 10;
    }

    protected function contactNameMissing(): bool
    {
        if (blank($this->applicant?->contactFirstName()) && blank($this->applicant?->contactLastName())) {
            return true;
        }

        if ($this->applicantContactNameMissing()) {
            return true;
        }

        return false;
    }

    protected function contactDetailsMissing()
    {
        return match (true) {
            $this->contactNameMissing() => true,
            $this->applicant instanceof PersonApplicant => $this->individualContactDetailsMissing(),
            $this->applicant instanceof CompanyApplicant => $this->companyContactDetailsMissing(),
            $this->applicant instanceof TrustApplicant => $this->trustContactDetailsMissing(),
            default => false
        };
    }

    protected function applicantContactNameMissing(): bool
    {
        return Str::of($this->applicant?->contactFirstName() ?: '')->squish()->append(
            Str::of($this->applicant?->contactLastName() ?: '')->squish()
        )->length() < 4;
    }

    protected function leadApplicationType(): string
    {
        if ($this->request->filled('loans.application_type')) {
            return $this->request->input('loans.application_type');
        }

        if ($this->applicant?->isBusiness()) {
            return ApplicationType::commercialCompany()->value;
        }

        return ApplicationType::consumerIndividual()->value;
    }

    protected function leadNotes(): string
    {
        return collect($this->traveler->getPackage()->application()->detailedComment)
            ->map(fn (DetailedComment $comment) => $comment->contextDescription
                ? "{$comment->contextDescription}: {$comment->comment}"
                : $comment->comment
            )
            ->when($this->applicant?->isBusiness(), fn (Collection $notes) => $notes->push(
                "Business Application: {$this->applicant->businessName}" // @phpstan-ignore-line
            ))
            ->implode("\n");
    }

    protected function getLoanType(?ReferralHubLoanType $loanType): LoanType
    {
        return match (true) {
            ! is_null($loanType) => $loanType->toLoanType(),
            $this->request->filled('loans.type') => LoanType::from($this->request->input('loans.type')),
            default => LoanType::assetFinance(),
        };
    }

    protected function isFinanceForBusinessPurposes(?ReferralHubLoanType $loanType): bool
    {
        if ($this->applicant?->isBusiness()) {
            return true;
        }

        return $loanType?->isFinanceForBusiness() ?: false;
    }

    private function individualContactDetailsMissing(): bool
    {
        return $this->contactEmailMissing()
            && $this->contactMobileMissing()
            && $this->phoneMissing($this->applicant?->contactHome());
    }

    private function companyContactDetailsMissing(): bool
    {
        return $this->contactEmailMissing()
            && $this->contactMobileMissing()
            && $this->phoneMissing($this->applicant?->contactOffice())
            && $this->phoneMissing($this->applicant?->contactOther());
    }

    private function trustContactDetailsMissing(): bool
    {
        return $this->contactEmailMissing()
            && $this->contactMobileMissing()
            && $this->phoneMissing($this->applicant?->contactOffice())
            && $this->phoneMissing($this->applicant?->contactOther());
    }
}
