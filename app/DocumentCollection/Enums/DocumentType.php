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

    case DriversLicence = 'Drivers Licence';

    case Medicare = 'Medicare';

    case NoticeOfAssessment = 'Notice of Assessment';

    case Passport = 'Passport';

    case Payslips = 'Payslips';

    case ProofOfAgeCard = 'Proof of Age Card';

    case RentalIncome = 'Rental Income';

    case SelfieID = 'Selfie ID';

    case TaxReturn = 'Tax Return';

    case VisaDocumentation = 'Visa Documentation';

    case CouncilRatesNotice = 'Council Rates Notice';

    case Centrelink = 'Centrelink';

    case BankStatements3Months = 'Bank Statements, 3 Months';

    case BankStatements6Months = 'Bank Statements, 6 Months';

    case BankStatements12Months = 'Bank Statements, 12 Months';

    case TrustDeed = 'Trust Deed';

    case ProfitAndLossStatement = 'Profit & Loss Statement';

    case BalanceSheet = 'Balance Sheet';

    case BasStatements = 'BAS Statements';

    case AtoIntegratedClientAccount = 'ATO Integrated Client Account';

    case AtoIncomeTaxAccount = 'ATO Income Tax Account';
}
