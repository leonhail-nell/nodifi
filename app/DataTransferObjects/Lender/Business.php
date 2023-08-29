<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields\Business as MacquarieBusiness;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields\Business as PepperBusiness;
use App\Lenders\Integrations\Westpac\DataTransferObjects\Fields\Business as WestpacBusiness;

/**
 * @see \App\Models\Application\Business
 */
class Business extends Lender
{
    public MacquarieBusiness $macquarie;

    public PepperBusiness $pepper;

    public WestpacBusiness $westpac;
}
