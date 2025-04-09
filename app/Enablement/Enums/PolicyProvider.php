<?php

declare(strict_types=1);

namespace App\Enablement\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum PolicyProvider: string
{
    use TriesFromNull;

    case AAIAAMI = 'AAI - AAMI';

    case AAIApia = 'AAI - Apia';

    case AAIBingle = 'AAI - Bingle';

    case AAICILIns = 'AAI - CIL Ins';

    case AAIGIO = 'AAI - GIO';

    case AAIInsureMyRide = 'AAI - Insure My Ride';

    case AAIJustCarIns = 'AAI - Just Car Ins';

    case AAIResilium = 'AAI - Resilium';

    case AAIShannons = 'AAI - Shannons';

    case AAISuncorp = 'AAI - Suncorp';

    case AAISuncorpIns = 'AAI - Suncorp Ins';

    case AAIVero = 'AAI - Vero';

    case ACEIns = 'ACE Ins';

    case AGIInsurance = 'AGI Insurance';

    case AIGAustralia = 'AIG Australia';

    case AioiNissayDowaInsurance = 'Aioi Nissay Dowa Insurance & Toyota Insurance';

    case AllianzAllianzIns = 'Allianz - Allianz Ins';

    case AllianzInsurance1Cover = 'Allianz Insurance - 1 Cover';

    case AnsvarInsurance = 'Ansvar Insurance';

    case AspenInsurance = 'Aspen Insurance';

    case AssetInsure = 'AssetInsure';

    case AustralianWarrantyNetwork = 'Australian Warranty Network';

    case AustbrokersAEITransport = 'Austbrokers AEI Transport';

    case AssureAustralia = 'Assure Australia';

    case AutoGeneral1300INSURANCE = 'Auto & General - 1300 INSURANCE';

    case AutoGeneral1stforWomanIns = 'Auto & General - 1st for Woman Ins';

    case AutoGeneralAusPost = 'Auto & General - Aus Post';

    case AutoGeneralAutoGenIns = 'Auto & General - Auto & Gen Ins';

    case AutoGeneralBestBuy = 'Auto & General - Best Buy';

    case AutoGeneralBudgetDirect = 'Auto & General - Budget Direct';

    case AutoGeneralCashback = 'Auto & General - Cashback';

    case AutoGeneralDodo = 'Auto & General - Dodo';

    case AutoGeneralIBUYECO = 'Auto & General - IBUYECO';

    case AutoGeneralOziCare = 'Auto & General - OziCare';

    case AutoGeneralVirgin = 'Auto & General - Virgin';

    case AutomotiveGlobal = 'Automotive Global';

    case AvantInsurance = 'Avant Insurance';

    case CallidenInsuranceArgis = 'Calliden Insurance - Argis';

    case CallidenInsuranceCalliden = 'Calliden Insurance - Calliden';

    case CallidenInsuranceFamousforBike = 'Calliden Insurance - Famous for Bike';

    case CallidenInsuranceDawes = 'Calliden Insurance - Dawes';

    case CGUInsuranceAusUnity = 'CGU Insurance - Aus Unity';

    case CGUInsuranceCGU = 'CGU Insurance - CGU';

    case CGUInsuranceCredicorp = 'CGU Insurance - Credicorp';

    case CGUInsuranceHBABUPA = 'CGU Insurance - HBA (BUPA)';

    case CGUInsuranceHBF = 'CGU Insurance - HBF';

    case ClubMarine = 'Club Marine';

    case CommonwealthInsurance = 'Commonwealth Insurance';

    case EldersInsurance = 'Elders Insurance';

    case EricInsuranceLimited = 'Eric Insurance Limited';

    case GuildInsurance = 'Guild Insurance';

    case GreatLakesReinsuranceUKPLC = 'Great Lakes Reinsurance (UK) PLC';

    case HarleyHeavenExtendedWarranty = 'Harley Heaven-Extended Warranty';

    case HollardAFA = 'Hollard - AFA';

    case HollardAI = 'Hollard - AI';

    case HollardAllParks = 'Hollard - All Parks';

    case HollardAustralianSeniorsInsuranceAgency = 'Hollard - Australian Seniors Insurance Agency';

    case HollardHollardIns = 'Hollard - Hollard Ins';

    case HollardInsuret = 'Hollard - Insuret';

    case HollardRealIns = 'Hollard - Real Ins';

    case HollardWoolworths = 'Hollard - Woolworths';

    case IAGReAusCGU = 'IAG Re Aus - CGU';

    case IAGReAusNRMA = 'IAG Re Aus - NRMA (NSW, QLD, ACT, & TAS)';

    case IAGReAusRACVWarranty = 'IAG Re Aus - RACV Warranty';

    case IAGReAusSGICNRMASA = 'IAG Re Aus - SGIC (NRMA - SA)';

    case IAGReAusSGIONRMAWA = 'IAG Re Aus - SGIO (NRMA - WA)';

    case IAGReAusSwann = 'IAG Re Aus - Swann';

    case IntegrityCarCareInsurance = 'Integrity Car Care - Insurance';

    case LENDLYPTYLTDINSURANCE = 'LENDLY PTY LTD INSURANCE';

    case LexusInsurance = 'Lexus Insurance';

    case MelbournesCheapestCarsExtendedWarranty = 'Melbournes Cheapest Cars - Extended Warranty';

    case MTAInsMTA = 'MTA Ins - MTA';

    case MuggaEnterprisesInsurance = 'Mugga Enterprises - Insurance';

    case NationalTransportInsurance = 'National Transport Insurance';

    case NationalWarrantyCompany = 'National Warranty Company';

    case NautilusMarine = 'Nautilus Marine';

    case OnePathGenInsANZ = 'OnePath Gen Ins - ANZ';

    case PowerTorqueInsurance = 'PowerTorque Insurance';

    case PresidianProriskInsurance = 'Presidian Prorisk Insurance';

    case PresidianInsurance = 'Presidian - Insurance';

    case PresidianDealerWarranty = 'Presidian Dealer Warranty';

    case QBEInsQBE = 'QBE Ins - QBE';

    case QBEInsuranceAustralia = 'QBE Insurance (Australia)';

    case RAAInsRAA = 'RAA Ins - RAA';

    case RACInsRAC = 'RAC Ins - RAC';

    case RACQInsRACQ = 'RACQ Ins - RACQ';

    case RACVInsuranceServices = 'RACV Insurance Services';

    case SmartgroupInsurance = 'Smartgroup Insurance';

    case StAndrewsInsStAndrews = 'St Andrews Ins - St Andrews';

    case SunstateMotorcycles = 'Sunstate Motorcycles';

    case TerritoryInsTio = 'Territory Ins - Tio';

    case TokioMarineNichidoFireInsurance = 'Tokio Marine & Nichido Fire Insurance';

    case ThisInsurance = 'This Insurance';

    case VirginiaSuretyCompanyTheWarrantyGroupAustralasiaPtyLtd = 'Virginia Surety Company - The Warranty Group Australasia Pty Ltd';

    case WesfarmersColesInsurance = 'Wesfarmers - Coles Insurance';

    case WesfarmersLumleyInsurance = 'Wesfarmers - Lumley Insurance';

    case WesfarmersOAMPSInsuranceBrokers = 'Wesfarmers - OAMPS Insurance Brokers';

    case WesfarmersWFI = 'Wesfarmers - WFI';

    case WRBerkleyInsuranceAustralia = 'WR Berkley Insurance Australia';

    case YamahaMotorcycleInsurance = 'Yamaha Motorcycle Insurance';

    case ZurichAusIns = 'Zurich Aus Ins';
}
