<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects;

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate\Applicant;
use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate\Declarations;
use App\Models\Application\Application as ApplicationModel;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Lookups\Wisr\LoanPurpose;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\DataTransferObject\DataTransferObject;

final class RateEstimate extends DataTransferObject
{
    /** @var float[] */
    public const ALLOWED_DISCOUNTS = [0.00, 0.25, 0.50, 0.75, 1.00, 1.25, 1.50, 1.75, 2.00];

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate\Applicant[] */
    public array $applicants;

    public ?Money $brokerFee;

    public Declarations $declarations;

    public ?string $googleClickId;

    public ?Money $loanAmount;

    public LoanPurpose $loanPurpose;

    public ?string $otherDetail;

    public ?float $rateDiscount;

    public ?bool $requestSecuredRate;

    public ?SecuredAssetDetails $securedAssetDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'brokerFee' => Money::make($parameters['brokerFee'] ?? null),
            'loanAmount' => Money::make($parameters['loanAmount'] ?? null),
            'loanPurpose' => LoanPurpose::from($parameters['loanPurpose']),
        ]));
    }

    public static function fromModel(ApplicationModel $application): self
    {
        $loanPurpose = LoanPurpose::fromNodifi(
            self::getLoanPurpose($application->loan)
        );

        return new self([
            // A rate estimate must include an array of applicants,
            // but may only contain a single applicant resource.
            'applicants' => [
                Applicant::fromModel($application->getPrimaryPerson()),
            ],
            'brokerFee' => $application->loan->lender_submission_fields->brokerFee->toDecimal(),
            'declarations' => Declarations::fromModel($application),
            'loanAmount' => $application->loan->lender_submission_fields->requiredLoanAmount->toDecimal(),
            'loanPurpose' => $loanPurpose,
            'otherDetail' => ! is_null($loanPurpose) ? $application->loan->personal_loan_reason : null,
            'rateDiscount' => self::getRateDiscount((float) $application->loan->customer_discount_rate),
            'requestSecuredRate' => $application->loan->isSecured(),
            'securedAssetDetails' => $application->loan->isSecured()
                ? SecuredAssetDetails::fromModel($application->purchases->first())
                : null,
        ]);
    }

    private static function getRateDiscount(float $discount): float
    {
        return (float) (Arr::last(
            self::ALLOWED_DISCOUNTS,
            fn ($number) => $number <= $discount,
        ) ?? Arr::last(self::ALLOWED_DISCOUNTS));
    }

    private static function getLoanPurpose(Loan $loan): string
    {
        return $loan->isUnsecured()
            ? $loan->personal_loan_reason
            : (string) PersonalLoanReason::motorOrLeisureVehicle();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'brokerFee' => (float) $this->brokerFee->toInteger(),
            'loanAmount' => (float) $this->loanAmount->toInteger(),
            'loanPurpose' => (string) $this->loanPurpose,
        ]);
    }
}
