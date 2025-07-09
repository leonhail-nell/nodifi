<?php

declare(strict_types=1);

namespace App\DocumentCollection\Enums;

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
