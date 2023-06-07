<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Credentials\Consumer;

use App\Lenders\Integrations\Pepper\Credentials\Pepper as BasePepper;

/**
 * @property-read  string  $loanWriter
 * @property-read  int  $merchant
 */
class Pepper extends BasePepper
{
    public const LENDER_QUOTE_ALGORITHM = 'nod-asset-pepper-consumer';
}
