<?php

declare(strict_types=1);

namespace App\Enums;

use ArchTech\Enums\Options;

/**
 * Caters for situations where the credit license may not be stored in MyCRM (the default).
 *
 * At the moment, mostly used to ensure we do not attempt to get a credit license from MyCRM for PSP when
 * generating an AFX agreement for them.
 */
enum CreditLicenseSource: string
{
    use Options;

    case Default = 'Default';

    case Other = 'Other';
}
