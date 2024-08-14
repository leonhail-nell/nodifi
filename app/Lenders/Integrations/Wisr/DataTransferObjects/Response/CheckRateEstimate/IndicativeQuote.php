<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimate;

use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class IndicativeQuote extends FlexibleDataTransferObject
{
    /**
     * The typo belongs to Wisr...
     */
    public ?float $comparisionRate;

    public Money $eligibleLoanAmount;

    public Money $estimateLoanAmount;

    public ?string $id;

    public bool $isEligible;

    public Money $monthlyRepayment;

    public ?float $rate;

    public int $term;

    public Money $totalRepayment;

    public bool $isBankStatementRequired;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'eligibleLoanAmount' => Money::make($parameters['eligibleLoanAmount'] ?? null),
            'estimateLoanAmount' => Money::make($parameters['estimateLoanAmount'] ?? null),
            'monthlyRepayment' => Money::make($parameters['monthlyRepayment'] ?? null),
            'totalRepayment' => Money::make($parameters['totalRepayment'] ?? null),
            'isBankStatementRequired' => $parameters['isBankStatementRequired'],
        ]));
    }
}
