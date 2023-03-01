<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\DirectDebitBankAccount;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Wisr\LoanPurpose;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class SubmitApplication extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant[] */
    public array $applicants;

    public DirectDebitBankAccount $directDebitBankAccount;

    public ?Money $loanAmount;

    public LoanPurpose $loanPurpose;

    public ?string $offerId;

    public ?string $otherDetail;

    public string $loanRequirementsAndObjectives;

    public ?bool $requestSecuredRate;

    public ?SecuredAssetDetails $securedAssetDetails;

    public bool $useESignatureContract = true;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'loanAmount' => Money::make($parameters['loanAmount']) ?? null,
            'loanPurpose' => LoanPurpose::from($parameters['loanPurpose']),
        ]));
    }

    public static function forRateEstimateOffer(string $offerId, Application $application): self
    {
        $loanPurpose = LoanPurpose::fromNodifi(
            static::getLoanPurpose($application->loan)
        );

        return new static([
            'applicants' => static::mapApplicants($application),
            'directDebitBankAccount' => DirectDebitBankAccount::fromModel($application->loan),
            'loanAmount' => $application->loan->lender_submission_fields->requiredLoanAmount->toDecimal(),
            'loanPurpose' => $loanPurpose,
            'loanRequirementsAndObjectives' => $application->loan->submission_comments,
            'offerId' => $offerId,
            'otherDetail' => ($loanPurpose?->equals(LoanPurpose::other()) ?: false)
                ? $application->loan->personal_loan_reason
                : null,
            'requestSecuredRate' => $application->loan->isSecured() ?: false,
            'securedAssetDetails' => $application->loan->isSecured()
                ? SecuredAssetDetails::fromModel($application->purchases->first())
                : null,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'loanAmount' => $this->loanAmount->toFloat(),
            'loanPurpose' => (string) $this->loanPurpose,
        ]);
    }

    private static function mapApplicants(Application $application)
    {
        return $application->people
            ->filter->isApplicant()
            ->map(fn (Person $person) => Applicant::fromModel($person))
            ->values()
            ->toArray();
    }

    private static function getLoanPurpose(Loan $loan): string
    {
        return $loan->isUnsecured()
            ? $loan->personal_loan_reason
            : (string) PersonalLoanReason::motorOrLeisureVehicle();
    }
}
