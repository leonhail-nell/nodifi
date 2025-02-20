<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Enums;

enum OfficerType: string
{
    case Individual = 'Individual';

    case Organisation = 'Organisation';
}
