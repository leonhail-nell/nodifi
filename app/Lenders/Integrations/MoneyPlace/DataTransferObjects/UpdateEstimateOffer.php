<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects;

use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;

class UpdateEstimateOffer extends DataTransferObject
{
    public Money $amount;

    public ?AssetPurchaseType $assetPurchaseType;

    public ?int $assetYear;

    public Money $brokerFee;

    /**
     * Id may be instantiated as `null` and set later using `withId`
     */
    public ?string $id;

    /**
     * Partner Code may be instantiated as `null` and set later using `withPartnerCode`
     */
    public ?string $partnerCode;

    public Product $product;

    public int $term;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make($parameters['amount'] ?? null),
            'assetPurchaseType' => AssetPurchaseType::tryFrom($parameters['assetPurchaseType']),
            'brokerFee' => Money::make($parameters['brokerFee'] ?? null),
            'product' => Product::from($parameters['product']),
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        return new static([
            'product' => $application->loan->isSecured()
                ? Product::secured()
                : Product::unsecured(),
            'amount' => $application->loan->lender_submission_fields->totalAmountFinanced->toInteger(),
            'term' => $application->loan->lender->moneyPlace->term,
            'brokerFee' => $application->loan->lender_submission_fields->brokerFee->toInteger(),
            'assetPurchaseType' => $application->loan->isSecured()
                ? AssetPurchaseType::fromNodifi($application->loan->sale_type)
                : null,
            'assetYear' => $application->loan->isSecured()
                ? min(2021, max(2000, $application->purchases->first()->year_of_manufacture))
                : null,
        ]);
    }

    public function toArray(): array
    {
        return collect([
            'amount' => $this->amount->toInteger(),
            'asset_purchase_type' => $this->assetPurchaseType?->value,
            'asset_year' => $this->assetYear,
            'broker_fee' => $this->brokerFee->toInteger(),
            'id' => $this->id,
            'partner_code' => $this->partnerCode,
            'product' => $this->product->value,
            'term' => $this->term,
        ])->filter()->toArray();
    }

    public function withPartnerCode(string $partnerCode): static
    {
        $this->partnerCode = $partnerCode;

        return $this;
    }

    public function withId(string $id): static
    {
        $this->id = $id;

        return $this;
    }
}
