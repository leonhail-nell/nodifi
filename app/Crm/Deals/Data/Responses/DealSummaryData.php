<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Data\LenderData;
use App\Enablement\Data\Responses\FixedPayment;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\PartTree;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptType;

#[TypeScript]
final class DealSummaryData extends Data
{
    private const int BALLOON_DUE_SOON_THRESHOLD_DAYS = 90;

    public function __construct(
        public readonly ?FixedPayment $balloon,
        public readonly ?int $balloonDueInDays,
        public readonly ?CarbonInterface $settlementDate,
        public readonly ?CarbonInterface $maturityDate,
        public readonly ?CarbonInterface $actualEarlyPayoutDate,
        public readonly ?CarbonInterface $createdDate,
        public readonly ?CarbonInterface $submittedDate,
        public readonly ?CarbonInterface $approvalDate,
        public readonly ?CarbonInterface $closedDate,
        public readonly Money $totalCommission,
        public readonly ?LenderData $lender,
        public readonly ?string $lenderReference,
        public readonly Money $totalAmountFinanced,
        public readonly Money $regularRepayment,
        public readonly int $paymentTerm,
        public readonly ?int $paymentTermInMonths,
        public readonly ?Frequency $paymentFrequency,
        /** @var array<\App\Crm\Deals\Data\Responses\PurchaseRowData> $purchasesSummary */
        public readonly array $purchasesSummary,
        public readonly Money $totalPurchasePrice,
        public readonly Money $totalDepositTrade,
        public readonly Money $totalAmountRequired,
        #[TypeScriptType('(\App\Crm\Deals\Data\Responses\PersonData|\App\Crm\Deals\Data\Responses\BusinessData)[]')]
        public readonly array $unlinkedApplicants,
        /** @var array<\App\Crm\Deals\Data\Responses\InvolvedPartyRowData> $involvedParties */
        public readonly array $involvedParties,
        /** @var array<\App\Crm\Deals\Data\Responses\RelatedContactRowData> $relatedContacts */
        public readonly array $relatedContacts,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $loan = $application->loanOrFail();

        return new self(
            balloon: FixedPayment::fromFixedPayment($loan->balloon),
            balloonDueInDays: self::balloonDueInDays($application),
            settlementDate: $application->settlement_date,
            maturityDate: $loan->maturity_date,
            actualEarlyPayoutDate: $application->actual_early_payout_date,
            createdDate: $application->created_at,
            submittedDate: collect([
                $application->submitted_to_assister_date,
                $application->submitted_to_lender_date,
            ])->filter()->min(),
            approvalDate: $application->approval_date,
            closedDate: $application->closed_date,
            totalCommission: Money::make($loan->total_commissions),
            lender: filled($loan->actualLender) ? LenderData::fromLender($loan->actualLender) : null,
            lenderReference: $loan->actual_lender_reference,
            totalAmountFinanced: Money::make($loan->actual_total_amount_financed),
            regularRepayment: Money::make($loan->regular_repayment),
            paymentTerm: $loan->actual_term_payments,
            paymentTermInMonths: $loan->actual_term_months,
            paymentFrequency: Frequency::tryFromNull($loan->actual_payment_frequency) ?: Frequency::monthly(),
            purchasesSummary: $application
                ->purchasesAndPolicies
                ->map(PurchaseRowData::fromPurchase(...))
                ->values()
                ->all(),
            totalPurchasePrice: Money::make($application
                ->purchasesAndPolicies
                ->sum(fn (Purchase $purchase) => $purchase->purchase_price)
            ),
            totalDepositTrade: Money::make($application
                ->purchasesAndPolicies
                ->map(fn (Purchase $purchase) => $purchase->cash_deposit + $purchase->trade_in_amount)
                ->sum()
            ),
            totalAmountRequired: Money::make($application
                ->purchasesAndPolicies
                ->sum(fn (Purchase $purchase) => $purchase->required_loan_amount)
            ),
            unlinkedApplicants: PartTree::make($application)
                ->entities()
                ->reject(fn (Person|Business $entity) => $entity->is_linked_to_crm)
                ->map(fn (Person|Business $entity) => $entity instanceof Person
                    ? PersonData::fromPerson($entity)
                    : BusinessData::fromBusiness($entity)
                )
                ->values()
                ->all(),
            involvedParties: PartTree::make($application)
                ->entities()
                ->map(fn (Person|Business $entity) => InvolvedPartyRowData::fromPersonOrBusiness($entity, $application))
                ->sortBy([
                    fn (InvolvedPartyRowData $a, InvolvedPartyRowData $b) => $a->sortPriority() <=> $b->sortPriority(),
                    ['name', 'asc'],
                ])
                ->values()
                ->all(),
            relatedContacts: $application
                ->relatedContacts
                ->map(RelatedContactRowData::fromRelatedContact(...))
                ->values()
                ->all(),
        );
    }

    private static function balloonDueInDays(Application $application): ?int
    {
        $loan = $application->loanOrFail();
        $maturityDate = $loan->maturity_date;

        if ($loan->balloon->amount->isZero() || is_null($maturityDate) || $maturityDate->isPast()) {
            return null;
        }

        $daysUntilMaturity = (int) Date::now()->diffInDays($maturityDate, absolute: true);

        if ($daysUntilMaturity < 1 || $daysUntilMaturity > self::BALLOON_DUE_SOON_THRESHOLD_DAYS) {
            return null;
        }

        return $daysUntilMaturity;
    }
}
