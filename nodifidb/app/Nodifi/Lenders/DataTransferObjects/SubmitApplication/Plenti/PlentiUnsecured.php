<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

class PlentiUnsecured extends Plenti
{
    protected static function definitionName(): string
    {
        return 'personalLoanBrokerApplication';
    }
}
