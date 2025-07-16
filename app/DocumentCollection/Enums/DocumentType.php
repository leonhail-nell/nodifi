<?php

declare(strict_types=1);

namespace App\DocumentCollection\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum DocumentType: string
{
    case CertifiedTrustDeed = 'Certified Trust Deed';

    case Custom = 'Custom';

    case DriversLicense = 'Drivers License';

    case Medicare = 'Medicare';

    case NoticeOfAssessment = 'Notice of Assessment';

    case Passport = 'Passport';

    case Payslip = 'Payslip';

    case ProofOfAgeCard = 'Proof of Age Card';

    case RentalIncome = 'Rental Income';

    case SelfieID = 'Selfie ID';

    case TaxReturn = 'Tax Return';

    case VisaDocumentation = 'Visa Documentation';
}
