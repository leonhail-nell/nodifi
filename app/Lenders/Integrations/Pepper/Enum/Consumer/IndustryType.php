<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum IndustryType: string
{
    use TriesFromNull;
    use Values;

    case AccommodationAndFoodServices = 'ACCOMMODATION AND FOOD SERVICES';

    case AdministrativeAndSupportServices = 'ADMINISTRATIVE AND SUPPORT SERVICES';

    case AgricultureForestryAndFishing = 'AGRICULTURE FORESTRY AND FISHING';

    case ArtsAndRecreationServices = 'ARTS AND RECREATION SERVICES';

    case Construction = 'CONSTRUCTION';

    case EducationAndTraining = 'EDUCATION AND TRAINING';

    case ElectricityGasWaterAndWasteServices = 'ELECTRICITY GAS WATER AND WASTE SERVICES';

    case FinancialAndInsuranceServices = 'FINANCIAL AND INSURANCE SERVICES';

    case HealthCareAndSocialAssistance = 'HEALTH CARE AND SOCIAL ASSISTANCE';

    case InformationMediaAndTelecommunications = 'INFORMATION MEDIA AND TELECOMMUNICATIONS';

    case Manufacturing = 'MANUFACTURING';

    case Mining = 'MINING';

    case OtherServices = 'OTHER SERVICES';

    case ProfessionalScientificAndTechnicalServices = 'PROFESSIONAL SCIENTIFIC AND TECHNICAL SERVICES';

    case PublicAdministrationAndSafety = 'PUBLIC ADMINISTRATION AND SAFETY';

    case RentalHiringAndRealEstateServices = 'RENTAL HIRING AND REAL ESTATE SERVICES';

    case RetailTrade = 'RETAIL TRADE';

    case TransportPostalAndWarehousing = 'TRANSPORT POSTAL AND WAREHOUSING';

    case WholesaleTrade = 'WHOLESALE TRADE';
}
