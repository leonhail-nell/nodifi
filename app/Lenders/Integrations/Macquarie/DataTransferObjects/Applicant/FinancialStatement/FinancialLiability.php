<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\FinancialLiabilityType;
use App\Lenders\Integrations\Macquarie\Enum\Financier;
use App\Models\Application\Expense as NodifiExpense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

final class FinancialLiability extends DataTransferObject
{
    /**
     * Sequence may be instantiated as `null` and set later using `withSequence`
     */
    public ?int $sequence;

    public FinancialLiabilityType $type;

    public Money $balance;

    /**
     * Sequence may be instantiated as `null` and set later using `withAssetSequenceLink`
     */
    public ?int $assetSequenceLink;

    public Money $monthlyPayment;

    public ?Financier $financier;

    public ?bool $payoutFlag;

    public ?CarbonInterface $endDate;

    public ?Money $limitAmount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => FinancialLiabilityType::from($parameters['type']),
            'financier' => Financier::from($parameters['financier']),
            'balance' => Money::make($parameters['balance']),
            'monthlyPayment' => Money::make($parameters['monthlyPayment']),
            'endDate' => Date::parse($parameters['endDate']),
            'limitAmount' => Money::make($parameters['limitAmount']),
        ]));
    }

    public static function fromLiability(Liability $liability): ?self
    {
        if (is_null($liability)) {
            return null;
        }

        return new self([
            'type' => FinancialLiabilityType::fromNodifi($liability->kind_id),
            'balance' => $liability->amount_owing,
            'monthlyPayment' => $liability->expenses->bcsum(
                fn (NodifiExpense $expense) => NormalisePaymentFrequency::make(
                    NodifiFrequency::tryFrom($expense->payment_frequency),
                    $expense->payment_amount ?: 0,
                )->toMonthly()
            ),
            'financier' => Financier::fromNodifi($liability->financial_institution),
            'payoutFlag' => filter_var($liability->to_be_paid_out, FILTER_VALIDATE_BOOLEAN),
            'endDate' => $liability->end_date,
            'limitAmount' => $liability->credit_limit,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray(), except: [
            'sequence',
            'balance',
            'monthlyPayment',
            'endDate',
            'limitAmount',
            'assetSequenceLink',
            'payoutFlag',
        ]), [
            'balance' => $this->balance->toDecimal(),
            'monthlyPayment' => $this->monthlyPayment->toDecimal(),
            'endDate' => $this->endDate->format('d/m/Y'),
            'limitAmount' => $this->limitAmount->toDecimal(),
        ]), 'snake');
    }

    public function withSequence(int $number): static
    {
        $this->sequence = $number;

        return $this;
    }

    public function withAssetSequenceLink(?int $number): static
    {
        if ($number) {
            $this->assetSequenceLink = $number;
        }

        return $this;
    }
}
