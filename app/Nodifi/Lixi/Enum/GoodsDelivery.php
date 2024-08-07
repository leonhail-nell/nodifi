<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self alreadyDelivered()
 * @method static self toBeDeliveredOnPayment()
 * @method static self willBeDeliveredOnDate()
 * @method static bool isAlreadyDelivered(int|string $value = null)
 * @method static bool isToBeDeliveredOnPayment(int|string $value = null)
 * @method static bool isWillBeDeliveredOnDate(int|string $value = null)
 */
class GoodsDelivery extends Enum
{
    protected static function values(): array
    {
        return [
            'alreadyDelivered' => 'Already Delivered',
            'toBeDeliveredOnPayment' => 'To Be Delivered on Payment',
            'willBeDeliveredOnDate' => 'Will Be Delivered on Date',
        ];
    }
}
