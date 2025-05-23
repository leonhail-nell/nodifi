<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Enums;

enum OrganisationNumberType: string
{
    case AustralianCompanyNumber = 'ACN';

    case AustralianRegisteredBodyNumber = 'ARBN';

    case AustralianRegisteredSchemeNumber = 'ARSN';

    case Unknown = 'Number';
}
