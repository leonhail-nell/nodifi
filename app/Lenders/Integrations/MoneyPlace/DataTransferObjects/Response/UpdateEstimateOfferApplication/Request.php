<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\UpdateEstimateOfferApplication;

use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class Request extends FlexibleDataTransferObject
{
    public Money $amount;

    public ?AssetPurchaseType $assetPurchaseType;

    public ?int $assetYear;

    public Money $brokerFee;

    public string $id;

    public ?string $partnerCode;

    public Product $product;

    public int $term;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make($parameters['amount'] ?? null),
            'assetPurchaseType' => AssetPurchaseType::tryFrom($parameters['assetPurchaseType'] ?? null),
            'brokerFee' => Money::make($parameters['brokerFee'] ?? null),
            'product' => Product::tryFrom($parameters['product'] ?? null),
            'purpose' => Purpose::tryFrom($parameters['purpose'] ?? null),
        ]));
    }
}
