<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

class PlentiSecured extends Plenti
{
    protected static function definitionName(): string
    {
        return 'wholesaleApplication';
    }
}
