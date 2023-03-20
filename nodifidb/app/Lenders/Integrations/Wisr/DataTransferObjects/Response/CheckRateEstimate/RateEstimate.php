<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimate;

use App\Lenders\Integrations\Wisr\Enum\EquifaxIdMatrixIndicator;
use App\Lenders\Integrations\Wisr\Enum\RateType;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class RateEstimate extends FlexibleDataTransferObject
{
    public bool $equifaxAccessSeekerReceived;

    public EquifaxIdMatrixIndicator $equifaxIdMatrixIndicator;

    public bool $illionAccessSeekerReceived;

    public ?Fees $fees;

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimate\IndicativeQuote[] */
    public array $indicativeQuotes;

    public ?string $rateCardVersion;

    public ?float $rateDiscount;

    public ?RateType $rateType;

    public ?Money $requestedLoanAmount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'equifaxIdMatrixIndicator' => EquifaxIdMatrixIndicator::from($parameters['equifaxIdMatrixIndicator']),
            'rateDiscount' => (float) ($parameters['rateDiscount'] ?? null),
            'rateType' => RateType::tryFrom($parameters['rateType'] ?? null),
            'requestedLoanAmount' => Money::make($parameters['requestedLoanAmount'] ?? null),
        ]));
    }
}
