<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Lenders\Integrations\FinanceOne\Enum\FeePaymentReference;
use App\Lenders\Integrations\FinanceOne\Enum\Frequency;
use App\Lenders\Integrations\FinanceOne\Enum\LoanPurpose;
use App\Models\Application\Loan as LoanModel;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class Loan extends DataTransferObject
{
    public LoanPurpose $purpose;

    public int $term;

    public Money $repaymentCapacity;

    public Frequency $repaymentFrequency;

    public FeePaymentReference $feePaymentPreference;

    public ?string $otherFeaturesOrRequirements;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'repaymentCapacity' => Money::make($parameters['repaymentCapacity']),
            'repaymentFrequency' => Frequency::from($parameters['repaymentFrequency']),
            'feePaymentPreference' => FeePaymentReference::from($parameters['feePaymentPreference']),
        ]));
    }

    public static function fromLoan(LoanModel $loan): self
    {
        return new self([
            'purpose' => LoanPurpose::fromNodifi(PurchaseKind::tryFrom($loan->application->purchases->first()->kind_id)),
            'term' => $loan->lender_submission_fields->termMonths,
            'repaymentCapacity' => $loan->repaymentCapacity(),
            'repaymentFrequency' => Frequency::monthly(),
            'feePaymentPreference' => FeePaymentReference::payUpfront(),
            'otherFeaturesOrRequirements' => $loan->submission_comments,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'term',
            'repaymentCapacity',
        ]), [
            'repaymentCapacity' => $this->repaymentCapacity->toFloat(),
        ]);
    }
}
