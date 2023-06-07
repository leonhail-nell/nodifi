<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Credentials\Commercial;

use App\Lenders\Integrations\Pepper\Credentials\Pepper as BasePepper;

class Pepper extends BasePepper
{
    public const LENDER_QUOTE_ALGORITHM = 'nod-asset-pepper';
}
