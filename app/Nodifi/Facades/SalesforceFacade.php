<?php

namespace App\Nodifi\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static object query(string $queryString)
 * @method static object create(array $data, string $sfObject)
 * @method static void update(array $data, string $sfObject)
 */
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
