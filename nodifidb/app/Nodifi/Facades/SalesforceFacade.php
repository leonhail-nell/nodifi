<?php

namespace App\Nodifi\Facades;

use Illuminate\Support\Facades\Facade;

class SalesforceFacade extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'salesforce';
    }
}
