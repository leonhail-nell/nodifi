<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\Westpac\DataTransferObjects\Fields\Address as WestpacAddress;

/**
 * @see \App\Models\Application\Address
 */
class Address extends Lender
{
    public WestpacAddress $westpac;
}
