<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

class PlentiSecured extends Plenti
{
    protected static function definitionName(): string
    {
        return 'wholesaleApplication';
    }
}
