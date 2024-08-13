<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\AllPAAP;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\MotorBike;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\MotorVehicle;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\OtherGoods;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\RecreationalAsset;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\Watercraft;
use App\Models\Application\Purchase;
use Spatie\DataTransferObject\DataTransferObject;

final class Security extends DataTransferObject
{
    public bool $preApproval;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\MotorVehicle[] */
    public array $motorVehicles;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\MotorBike[] */
    public array $motorbikes;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\RecreationalAsset[] */
    public array $recreationalAssets;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\Watercraft[] */
    public array $watercraft;

    /** @var App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\AllPAAP[] */
    public array $allPAAP;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\OtherGoods[] */
    public array $otherGoods;

    public static function fromPurchase(Purchase $purchase): ?self
    {
        return new self([
            'preApproval' => filter_var($purchase->vehicle_known, FILTER_VALIDATE_BOOLEAN),
            'motorVehicles' => $purchase->isMotorVehicle()
                ? [MotorVehicle::fromPurchase($purchase)]
                : [],
            'motorbikes' => $purchase->isMotorBike()
                ? [MotorBike::fromPurchase($purchase)]
                : [],
            'recreationalAssets' => $purchase->isRecreational()
                ? [RecreationalAsset::fromPurchase($purchase)]
                : [],
            'watercraft' => $purchase->isWatercraft()
                ? [Watercraft::fromPurchase($purchase)]
                : [],
            'allPAAP' => (new AllPAAP())->toArray(),
            'otherGoods' => self::isOtherSecurity($purchase)
                ? [OtherGoods::fromPurchase($purchase)]
                : [],
        ]);
    }

    protected static function isOtherSecurity(Purchase $purchase): bool
    {
        return ! $purchase->isMotorBike()
            && ! $purchase->isRecreational()
            && ! $purchase->isWatercraft()
            && ! $purchase->isMotorVehicle();
    }
}
