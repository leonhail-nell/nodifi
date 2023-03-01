<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

class PlentiUnsecured extends Plenti
{
    protected static function definitionName(): string
    {
        return 'personalLoanBrokerApplication';
    }
}
