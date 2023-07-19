<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields\Business as MacquarieBusiness;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields\Business as PepperBusiness;

/**
 * @see \App\Models\Application\Business
 */
class Business extends Lender
{
    public PepperBusiness $pepper;

    public MacquarieBusiness $macquarie;
}
