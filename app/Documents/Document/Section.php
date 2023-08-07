<?php

declare(strict_types=1);

namespace App\Documents\Document;

enum Section: string
{
    case CreditRepresentative = 'credit_rep';

    case CreditRepresentativeTrust = 'credit_rep_trust';

    case CreditLicense = 'credit_license';

    case CreditLicenseTrust = 'credit_license_trust';
}
