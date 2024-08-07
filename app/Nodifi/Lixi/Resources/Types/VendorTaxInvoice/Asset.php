<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\VendorTaxInvoice;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\GoodsDelivery;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Asset extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $assetDescription;

    public ?CarbonInterface $deliveryDate;

    /** @var float|int|null */
    public $depositPaid;

    /** @var float|int|null */
    public $finalPosition;

    public ?GoodsDelivery $goodsDelivery;

    /** @var float|int|null */
    public $GSTComponent;

    /** @var float|int|null */
    public $nonTaxableAmount;

    /** @var float|int|null */
    public $onCosts;

    /** @var float|int|null */
    public $payout;

    /** @var float|int|null */
    public $refund;

    /** @var float|int|null */
    public $taxableAmountOfAsset;

    /** @var float|int|null */
    public $totalCostOfAsset;

    /** @var float|int|null */
    public $tradeIn;

    public ?string $uniqueAssetIdentifier;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'deliveryDate' => $this->parseDate(data_get($parameters, 'deliveryDate')),
            'goodsDelivery' => GoodsDelivery::tryFrom(data_get($parameters, 'goodsDelivery')),
        ]));
    }
}
