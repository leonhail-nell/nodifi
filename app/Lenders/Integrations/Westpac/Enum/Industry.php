<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use Illuminate\Support\Str;

enum Industry: string implements HasLabel
{
    use Labellable;

    case AgricultureForestryFishingAndHunting = '0100P';

    case PlantNurseries = '0111P';

    case CutFlowerFlowerSeedGrowing = '0112P';

    case VegetableGrowing = '0113P';

    case GrapeGrowing = '0114P';

    case ApplePearGrowing = '0115P';

    case StoneFruitGrowing = '0116P';

    case KiwiFruitGrowing = '0117P';

    case CitrusFruitGrowing = '0118P';

    case FruitGrowingNec = '0119P';

    case GrainGrowing = '0121P';

    case GrainSheepFarming = '0122P';

    case SheepBeefCattleFarming = '0123P';

    case SheepFarming = '0124P';

    case BeefCattleFarming = '0125P';

    case GrainBeefCattleFarming = '0126P';

    case OilseedsGrainLegumesGrowing = '0127P';

    case DairyCattleFarming = '0130P';

    case PoultryFarmingMeat = '0141P';

    case PoultryFarmingEggs = '0142P';

    case PigFarming = '0151P';

    case HorseFarming = '0152P';

    case DeerFarming = '0153P';

    case LivestockFarmingNec = '0159P';

    case SugarCaneGrowing = '0161P';

    case CottonGrowing = '0162P';

    case CropPlantGrowingNec = '0169P';

    case CottonGinning = '0211P';

    case ShearingServices = '0212P';

    case AerialAgriculturalServices = '0213P';

    case ServicesToAgricultureNec = '0219P';

    case HuntingTrapping = '0220P';

    case Forestry = '0301P';

    case Logging = '0302P';

    case ServicesToForestry = '0303P';

    case RockLobsterFishing = '0411P';

    case PrawnFishing = '0412P';

    case FinfishTrawling = '0413P';

    case SquidJigging = '0414P';

    case LineFishing = '0415P';

    case MarineFishingNec = '0419P';

    case Aquaculture = '0420P';

    case MiningAndServicesToMiningIndustry = '1000P';

    case BlackCoalMining = '1101P';

    case BrownCoalMining = '1102P';

    case OilGasExtraction = '1200P';

    case IronOreMining = '1311P';

    case BauxiteMining = '1312P';

    case CopperOreMining = '1313P';

    case GoldOreMining = '1314P';

    case MineralSandMining = '1315P';

    case NickelOreMining = '1316P';

    case SilverLeadZincOreMining = '1317P';

    case MetalOreMiningNec = '1319P';

    case GravelSandQuarrying = '1411P';

    case ConstructionMaterialMiningNec = '1419P';

    case OtherMining = '1420P';

    case PetroleumExplorationOwnAccount = '1511P';

    case PetroleumExplorationServices = '1512P';

    case MineralExplorationOwnAccount = '1513P';

    case MineralExplorationServices = '1514P';

    case OtherMiningServices = '1520P';

    case Manufacturing = '2000P';

    case MeatProcessing = '2111P';

    case PoultryProcessing = '2112P';

    case BaconHamSmallgoodManufacturing = '2113P';

    case MilkCreamProcessing = '2121P';

    case IceCreamManufacturing = '2122P';

    case DairyProductManufacturingNec = '2129P';

    case FruitVegetableProcessing = '2130P';

    case OilFatManufacturing = '2140P';

    case FlourMillProductManufacturing = '2151P';

    case CerealFoodBakingMixManufacturing = '2152P';

    case BreadManufacturing = '2161P';

    case CakePastryManufacturing = '2162P';

    case BiscuitManufacturing = '2163P';

    case SugarManufacturing = '2171P';

    case ConfectioneryManufacturing = '2172P';

    case SeafoodProcessing = '2173P';

    case PreparedAnimalBirdFeedManufacturing = '2174P';

    case FoodManufacturingNec = '2179P';

    case SoftDrinkCordialSyrupManufacturing = '2181P';

    case BeerMaltManufacturing = '2182P';

    case WineManufacturing = '2183P';

    case SpiritManufacturing = '2184P';

    case TobaccoProductManufacturing = '2190P';

    case WoolScouring = '2211P';

    case SyntheticFibreTextileManufacturing = '2212P';

    case CottonTextileManufacturing = '2213P';

    case WoolTextileManufacturing = '2214P';

    case TextileFinishing = '2215P';

    case MadeUpTextileProductManufacturing = '2221P';

    case TextileFloorCoveringManufacturing = '2222P';

    case RopeCordageTwineManufacturing = '2223P';

    case TextileProductManufacturingNec = '2229P';

    case HosieryManufacturing = '2231P';

    case CardiganPulloverManufacturing = '2232P';

    case KnittingMillProductManufacturingNec = '2239P';

    case MensBoysWearManufacturing = '2241P';

    case WomensGirlsWearManufacturing = '2242P';

    case SleepwearUnderwearInfantClothingManufacturing = '2243P';

    case ClothingManufacturingNec = '2249P';

    case FootwearManufacturing = '2250P';

    case LeatherTanningFurDressing = '2261P';

    case LeatherLeatherSubstituteProductManufacturing = '2262P';

    case LogSawmilling = '2311P';

    case WoodChipping = '2312P';

    case TimberResawingDressing = '2313P';

    case PlywoodVeneerManufacturing = '2321P';

    case FabricatedWoodManufacturing = '2322P';

    case WoodenStructuralComponentManufacturing = '2323P';

    case WoodProductManufacturingNec = '2329P';

    case PulpPaperPaperboardManufacturing = '2331P';

    case SolidPaperboardContainerManufacturing = '2332P';

    case CorrugatedPaperboardContainerManufacturing = '2333P';

    case PaperBagSackManufacturing = '2334P';

    case PaperPaperProductManufacturingNec = '2339P';

    case PaperStationeryManufacturing = '2411P';

    case Printing = '2412P';

    case ServicesToPrinting = '2413P';

    case NewspaperPrintingOrPublishing = '2421P';

    case OtherPeriodicalPublishing = '2422P';

    case BookOtherPublishing = '2423P';

    case RecordedMediaManufacturingPublishing = '2430P';

    case PetroleumRefining = '2510P';

    case PetroleumCoalProductManufacturingNec = '2520P';

    case FertiliserManufacturing = '2531P';

    case IndustrialGasManufacturing = '2532P';

    case SyntheticResinManufacturing = '2533P';

    case OrganicIndustrialChemicalManufacturingNec = '2534P';

    case InorganicIndustrialChemicalManufacturingNec = '2535P';

    case ExplosiveManufacturing = '2541P';

    case PaintManufacturing = '2542P';

    case MedicinalPharmaceuticalProductManufacturing = '2543P';

    case PesticideManufacturing = '2544P';

    case SoapOtherDetergentManufacturing = '2545P';

    case CosmeticToiletryPreparationManufacturing = '2546P';

    case InkManufacturing = '2547P';

    case ChemicalProductManufacturingNec = '2549P';

    case RubberTyreManufacturing = '2551P';

    case RubberProductManufacturingNec = '2559P';

    case PlasticBlowMouldedProductManufacturing = '2561P';

    case PlasticExtrudedProductManufacturing = '2562P';

    case PlasticBagFilmProductManufacturing = '2563P';

    case PlasticProductRigidReinforcedManufacturing = '2564P';

    case PlasticFoamProductManufacturing = '2565P';

    case PlasticInjectionManufacturingMouldedProduct = '2566P';

    case GlassGlassProductManufacturing = '2610P';

    case ClayBrickManufacturing = '2621P';

    case CeramicProductManufacturing = '2622P';

    case CeramicTilePipeManufacturing = '2623P';

    case CeramicProductManufacturingNec = '2629P';

    case CementLimeManufacturing = '2631P';

    case PlasterProductManufacturing = '2632P';

    case ConcreteSlurryManufacturing = '2633P';

    case ConcretePipeBoxCulvertManufacturing = '2634P';

    case ConcreteProductManufacturingNec = '2635P';

    case NonMetallicMineralProductManufacturingNec = '2640P';

    case BasicIronSteelManufacturing = '2711P';

    case IronSteelCastingForging = '2712P';

    case SteelPipeTubeManufacturing = '2713P';

    case AluminaProduction = '2721P';

    case AluminiumSmelting = '2722P';

    case CopperSilverLeadZincSmeltingRefining = '2723P';

    case BasicNonFerrousMetalManufacturingNec = '2729P';

    case AluminiumRollingsDrawingExtruding = '2731P';

    case NonFerrousMetalRollingDrawingExtrudingNec = '2732P';

    case NonFerrousMetalCasting = '2733P';

    case StructuralSteelFabricating = '2741P';

    case ArchitecturalAluminiumProductManufacturing = '2742P';

    case StructuralMetalProductManufacturingNec = '2749P';

    case MetalContainerManufacturing = '2751P';

    case SheetMetalProductManufacturingNec = '2759P';

    case HandToolGeneralHardwareManufacturing = '2761P';

    case SpringWireProductManufacturing = '2762P';

    case NutBoltScrewRivetManufacturing = '2763P';

    case MetalCoatingFinishing = '2764P';

    case NonFerrousPipeFittingManufacturing = '2765P';

    case FabricatedMetalProductManufacturingNec = '2769P';

    case MotorVehicleManufacturing = '2811P';

    case MotorVehicleBodyManufacturing = '2812P';

    case AutomotiveElectricalInstrumentManufacturing = '2813P';

    case AutomotiveComponentManufacturingNec = '2819P';

    case Shipbuilding = '2821P';

    case Boatbuilding = '2822P';

    case RailwayEquipmentManufacturing = '2823P';

    case AircraftManufacturing = '2824P';

    case TransportEquipmentManufacturingNec = '2829P';

    case PhotographicOpticalGoodManufacturing = '2831P';

    case MedicalSurgicalEquipmentManufacturing = '2832P';

    case ProfessionalScientificEquipmentManufacturingNec = '2839P';

    case ComputerBusinessMachineManufacturing = '2841P';

    case TelecommunicationBroadcastingTransceivingEquipment = '2842P';

    case ElectronicEquipmentManufacturingNec = '2849P';

    case HouseholdApplianceManufacturing = '2851P';

    case ElectricCableWireManufacturing = '2852P';

    case BatteryManufacturing = '2853P';

    case ElectricLightSignManufacturing = '2854P';

    case ElectricalEquipmentManufacturingNec = '2859P';

    case AgriculturalMachineryManufacturing = '2861P';

    case MiningConstructionMachineryManufacturing = '2862P';

    case FoodProcessingMachineryManufacturing = '2863P';

    case MachineToolPartManufacturing = '2864P';

    case LiftingMaterialHandlingEquipmentManufacturing = '2865P';

    case PumpCompressorManufacturing = '2866P';

    case CommercialSpaceHeatingCoolingEquipmentManufacturing = '2867P';

    case IndustrialMachineryEquipmentManufacturingNec = '2869P';

    case PrefabricatedMetalBuildingManufacturing = '2911P';

    case PrefabricatedBuildingManufacturingNec = '2919P';

    case WoodenFurnitureUpholsteredSeatManufacturing = '2921P';

    case SheetMetalFurnitureManufacturing = '2922P';

    case MattressManufacturingExceptRubber = '2923P';

    case FurnitureManufacturingNec = '2929P';

    case JewellerySilverwareManufacturing = '2941P';

    case ToySportingGoodManufacturing = '2942P';

    case ManufacturingNec = '2949P';

    case UtilitiesElectricityGasAndWater = '3000P';

    case ElectricitySupply = '3610P';

    case GasSupply = '3620P';

    case WaterSupply = '3701P';

    case SewerageDrainageServices = '3702P';

    case Construction = '4100P';

    case HouseConstruction = '4111P';

    case ResidentialBuildingConstructionNec = '4112P';

    case NonResidentialBuildingConstruction = '4113P';

    case IndustrialBuildingConstruction = '4114P';

    case RetailBuildingConstruction = '4115P';

    case HotelResortBuildingConstruction = '4116P';

    case CommercialBuildingConstruction = '4117P';

    case RoadBridgeConstruction = '4121P';

    case NonBuildingConstructionNec = '4122P';

    case SitePreparationServices = '4210P';

    case ConcretingServices = '4221P';

    case BricklayingServices = '4222P';

    case RoofingServices = '4223P';

    case StructuralSteelErectionServices = '4224P';

    case PlumbingServices = '4231P';

    case ElectricalServices = '4232P';

    case AirConditioningHeatingServices = '4233P';

    case FireSecuritySystemServices = '4234P';

    case PlasteringCeilingServices = '4241P';

    case CarpentryServices = '4242P';

    case TilingCarpetingServices = '4243P';

    case PaintingDecoratingServices = '4244P';

    case GlazingServices = '4245P';

    case LandscapingServices = '4251P';

    case ConstructionServicesNec = '4259P';

    case WholesaleAndRetailTrade = '4500P';

    case WoolWholesaling = '4511P';

    case CerealGrainWholesaling = '4512P';

    case FarmProduceSuppliesWholesalingNec = '4519P';

    case PetroleumProductWholesaling = '4521P';

    case MetalMineralWholesaling = '4522P';

    case ChemicalWholesaling = '4523P';

    case TimberWholesaling = '4531P';

    case BuildersSuppliesWholesalingNec = '4539P';

    case FarmConstructionMachineryWholesaling = '4611P';

    case ProfessionalEquipmentWholesaling = '4612P';

    case ComputerWholesaling = '4613P';

    case BusinessMachineWholesalingNec = '4614P';

    case ElectricalElectronicEquipmentWholesalingNec = '4615P';

    case MachineryEquipmentWholesalingNec = '4619P';

    case CarWholesaling = '4621P';

    case CommercialVehicleWholesaling = '4622P';

    case MotorVehicleNewPartDealing = '4623P';

    case MotorVehicleDismantlingUsedPartDealing = '4624P';

    case MeatWholesaling = '4711P';

    case PoultrySmallgoodWholesaling = '4712P';

    case DairyProduceWholesaling = '4713P';

    case FishWholesaling = '4714P';

    case FruitVegetableWholesaling = '4715P';

    case ConfectionerySoftDrinkWholesaling = '4716P';

    case LiquorWholesaling = '4717P';

    case TobaccoProductWholesaling = '4718P';

    case GroceryWholesalingNec = '4719P';

    case TextileProductWholesaling = '4721P';

    case ClothingWholesaling = '4722P';

    case FootwearWholesaling = '4723P';

    case HouseholdApplianceWholesaling = '4731P';

    case FurnitureWholesaling = '4732P';

    case FloorCoveringWholesaling = '4733P';

    case HouseholdGoodWholesalingNec = '4739P';

    case PhotographicEquipmentWholesaling = '4791P';

    case JewelleryWatchWholesaling = '4792P';

    case ToySportingGoodWholesaling = '4793P';

    case BookMagazineWholesaling = '4794P';

    case PaperProductWholesaling = '4795P';

    case PharmaceuticalToiletryWholesaling = '4796P';

    case WholesalingNec = '4799P';

    case SupermarketGroceryStores = '5110P';

    case FreshMeatFishPoultryRetailing = '5121P';

    case FruitVegetableRetailing = '5122P';

    case LiquorRetailing = '5123P';

    case BreadCakeRetailing = '5124P';

    case TakeawayFoodRetailing = '5125P';

    case MilkVending = '5126P';

    case SpecialisedFoodRetailingNec = '5129P';

    case DepartmentStores = '5210P';

    case ClothingRetailing = '5221P';

    case FootwearRetailing = '5222P';

    case FabricOtherSoftGoodRetailing = '5223P';

    case FurnitureRetailing = '5231P';

    case FloorCoveringRetailing = '5232P';

    case DomesticHardwareHousewareRetailing = '5233P';

    case DomesticApplianceRetailing = '5234P';

    case RecordedMusicRetailing = '5235P';

    case SportCampingEquipmentRetailing = '5241P';

    case ToyGameRetailing = '5242P';

    case NewspaperBookStationeryRetailing = '5243P';

    case PhotographicEquipmentRetailing = '5244P';

    case MarineEquipmentRetailing = '5245P';

    case PharmaceuticalCosmeticToiletryRetailing = '5251P';

    case AntiqueUsedGoodRetailing = '5252P';

    case GardenEquipmentRetailing = '5253P';

    case FlowerRetailing = '5254P';

    case WatchJewelleryRetailing = '5255P';

    case RetailingNec = '5259P';

    case HouseholdEquipmentRepairServicesElectrical = '5261P';

    case HouseholdEquipmentRepairServicesNec = '5269P';

    case ServiceStationsAndMechanicalWorkshops = '5300P';

    case CarRetailing = '5311P';

    case MotorCycleDealing = '5312P';

    case TrailerCaravanDealing = '5313P';

    case AutomotiveFuelRetailing = '5321P';

    case AutomotiveElectricalServices = '5322P';

    case SmashRepairing = '5323P';

    case TyreRetailing = '5324P';

    case AutomotiveRepairServicesNec = '5329P';

    case Accommodation = '5710P';

    case PubsTavernsBars = '5720P';

    case CafesRestaurants = '5730P';

    case ClubsHospitality = '5740P';

    case TransportAndStorage = '6100P';

    case RoadFreightTransport = '6110P';

    case LongDistanceBusTransport = '6121P';

    case ShortDistanceBusTransportIncludingTramway = '6122P';

    case TaxiOtherRoadPassengerTransport = '6123P';

    case RailTransport = '6200P';

    case InternationalSeaTransport = '6301P';

    case CoastalWaterTransport = '6302P';

    case InlandWaterTransport = '6303P';

    case ScheduledInternationalAirTransport = '6401P';

    case ScheduledDomesticAirTransport = '6402P';

    case AirSpaceTransport = '6403P';

    case NonScheduleAirSpaceTransport = '6404P';

    case PipelineTransport = '6501P';

    case TransportNec = '6509P';

    case ParkingServices = '6611P';

    case ServicesToRoadTransportNec = '6619P';

    case Stevedoring = '6621P';

    case WaterTransportTerminals = '6622P';

    case PortOperators = '6623P';

    case ServicesToWaterTransportNec = '6629P';

    case ServicesToAirTransport = '6630P';

    case TravelAgencyServices = '6641P';

    case RoadFreightForwarding = '6642P';

    case FreightForwardingExceptRoad = '6643P';

    case CustomsAgencyServices = '6644P';

    case ServicesToTransportNec = '6649P';

    case GrainStorage = '6701P';

    case StorageNec = '6709P';

    case Communications = '7100P';

    case PostalServices = '7111P';

    case CourierServices = '7112P';

    case TelecommunicationServices = '7120P';

    case FinancialServicesProfessionalConsultingServicesRealEstateAgents = '7300P';

    case CentralBank = '7310P';

    case Banks = '7321P';

    case BuildingSocieties = '7322P';

    case CreditUnions = '7323P';

    case MoneyMarketDealers = '7324P';

    case DepositTakingFinanciersNec = '7329P';

    case OtherFinanciers = '7330P';

    case FinancialAssetInvestors = '7340P';

    case LifeInsurance = '7411P';

    case SuperannuationFunds = '7412P';

    case HealthInsurance = '7421P';

    case GeneralInsurance = '7422P';

    case FinancialAssetBrokingServices = '7511P';

    case ServicesToFinanceInvestmentNec = '7519P';

    case ServicesToInsurance = '7520P';

    case ResidentialPropertyOperatorsOrInvestors = '7711P';

    case CommercialPropertyDevelopers = '7712P';

    case ResidentialPropertyDevelopers = '7713P';

    case IndustrialPropertyDevelopersOrInvestors = '7714P';

    case RetailPropertyDevelopersOrInvestors = '7715P';

    case HotelResortPropertyDevelopersOrInvestors = '7716P';

    case CommercialPropertyDevelopersOrInvestors = '7717P';

    case NonResidentialPropertyOperatorsDevelopersOrInvestors = '7718P';

    case RealEstateAgents = '7720P';

    case NonFinancialAssetInvestors = '7730P';

    case MotorVehicleHiring = '7741P';

    case OtherTransportEquipmentLeasing = '7742P';

    case PlantHiringOrLeasing = '7743P';

    case ScientificResearch = '7810P';

    case ArchitecturalServices = '7821P';

    case SurveyingServices = '7822P';

    case ConsultingEngineeringServices = '7823P';

    case TechnicalServicesNec = '7829P';

    case DataProcessingServices = '7831P';

    case InformationStorageRetrievalServices = '7832P';

    case ComputerMaintenanceServices = '7833P';

    case ComputerConsultancyServices = '7834P';

    case LegalServices = '7841P';

    case AccountingServices = '7842P';

    case AdvertisingServices = '7851P';

    case CommercialArtDisplayServices = '7852P';

    case MarketResearchServices = '7853P';

    case BusinessAdministrativeServices = '7854P';

    case BusinessManagementServices = '7855P';

    case EmploymentPlacementServices = '7861P';

    case ContractStaffServices = '7862P';

    case SecretarialServices = '7863P';

    case SecurityInvestigativeServicesExceptPolice = '7864P';

    case PestControlServices = '7865P';

    case CleaningServices = '7866P';

    case ContractPackingServicesNec = '7867P';

    case BusinessServicesNec = '7869P';

    case CentralGovernmentAdministration = '8111P';

    case StateGovernmentAdministration = '8112P';

    case LocalGovernmentAdministration = '8113P';

    case Justice = '8120P';

    case ForeignGovernmentRepresentation = '8130P';

    case Defence = '8200P';

    case CommunityServicesSchoolsCharitiesNonProfitOrganisations = '8400P';

    case PreschoolEducation = '8410P';

    case PrimaryEducation = '8421P';

    case SecondaryEducation = '8422P';

    case CombinedPrimarySecondaryEducation = '8423P';

    case SpecialSchoolEducation = '8424P';

    case HigherEducation = '8431P';

    case TechnicalFurtherEducation = '8432P';

    case OtherEducation = '8440P';

    case HealthServicesDoctorsDentistsVeterinarians = '8600P';

    case HospitalsExceptPsychiatricHospitals = '8611P';

    case PsychiatricHospitals = '8612P';

    case NursingHomes = '8613P';

    case GeneralPracticeMedicalServices = '8621P';

    case SpecialistMedicalServices = '8622P';

    case DentalServices = '8623P';

    case PathologyServices = '8631P';

    case OptometryOpticalDispensing = '8632P';

    case AmbulanceServices = '8633P';

    case CommunityHealthCentres = '8634P';

    case PhysiotherapyServices = '8635P';

    case ChiropracticServices = '8636P';

    case HealthServicesNec = '8639P';

    case VeterinaryServices = '8640P';

    case ChildCareServices = '8710P';

    case AccommodationForTheAged = '8721P';

    case ResidentialCareServicesNec = '8722P';

    case NonResidentialCareServicesNec = '8729P';

    case RecreationalHospitalityEntertainment = '9100P';

    case FilmVideoProduction = '9111P';

    case FilmVideoDistribution = '9112P';

    case MotionPictureExhibition = '9113P';

    case RadioServices = '9121P';

    case TelevisionServices = '9122P';

    case Libraries = '9210P';

    case Museums = '9220P';

    case ZoologicalBotanicGardens = '9231P';

    case RecreationalParksGardens = '9239P';

    case MusicTheatreProduction = '9241P';

    case CreativeArts = '9242P';

    case SoundRecordingStudios = '9251P';

    case PerformingArtsVenues = '9252P';

    case ServicesToTheArtsNec = '9259P';

    case HorseDogRacing = '9311P';

    case SportsGroundsFacilitiesNec = '9312P';

    case SportsServicesToSportsNec = '9319P';

    case Lotteries = '9321P';

    case Casinos = '9322P';

    case GamblingServicesNec = '9329P';

    case OtherRecreationServices = '9330P';

    case VideoHireOutlets = '9511P';

    case PersonalHouseholdGoodsHiringNec = '9519P';

    case LaundriesDryCleaners = '9521P';

    case PhotographicFilmProcessing = '9522P';

    case PhotographicStudios = '9523P';

    case FuneralDirectorsCrematoriaCemeteries = '9524P';

    case GardeningServices = '9525P';

    case HairdressingBeautySalons = '9526P';

    case PersonalServicesNec = '9529P';

    case ReligiousOrganisations = '9610P';

    case BusinessProfessionalAssociations = '9621P';

    case LabourAssociations = '9622P';

    case InterestGroupsNec = '9629P';

    case PoliceServices = '9631P';

    case CorrectiveCentres = '9632P';

    case FireBrigadeServices = '9633P';

    case WasteDisposalServices = '9634P';

    case PrivateHouseholdsEmployingStaff = '9700P';

    public function asEmployment(): string
    {
        return Str::of($this->value)->substr(0, -1)->append('Q')->toString();
    }

    public function label(): string
    {
        return match ($this) {
            self::AgricultureForestryFishingAndHunting => 'Agriculture, forestry, fishing and hunting',
            self::PlantNurseries => 'Plant Nurseries',
            self::CutFlowerFlowerSeedGrowing => 'Cut Flower & Flower Seed Growing',
            self::VegetableGrowing => 'Vegetable Growing',
            self::GrapeGrowing => 'Grape Growing',
            self::ApplePearGrowing => 'Apple & Pear Growing',
            self::StoneFruitGrowing => 'Stone Fruit Growing',
            self::KiwiFruitGrowing => 'Kiwi Fruit Growing',
            self::CitrusFruitGrowing => 'Citrus Fruit Growing',
            self::FruitGrowingNec => 'Fruit Growing n.e.c.',
            self::GrainGrowing => 'Grain Growing',
            self::GrainSheepFarming => 'Grain-Sheep Farming',
            self::SheepBeefCattleFarming => 'Sheep-Beef Cattle Farming',
            self::SheepFarming => 'Sheep Farming',
            self::BeefCattleFarming => 'Beef Cattle Farming',
            self::GrainBeefCattleFarming => 'Grain-Beef Cattle Farming',
            self::OilseedsGrainLegumesGrowing => 'Oilseeds & Grain Legumes Growing',
            self::DairyCattleFarming => 'Dairy Cattle Farming',
            self::PoultryFarmingMeat => 'Poultry Farming (Meat)',
            self::PoultryFarmingEggs => 'Poultry Farming (Eggs)',
            self::PigFarming => 'Pig Farming',
            self::HorseFarming => 'Horse Farming',
            self::DeerFarming => 'Deer Farming',
            self::LivestockFarmingNec => 'Livestock Farming n.e.c.',
            self::SugarCaneGrowing => 'Sugar Cane Growing',
            self::CottonGrowing => 'Cotton Growing',
            self::CropPlantGrowingNec => 'Crop & Plant Growing n.e.c.',
            self::CottonGinning => 'Cotton Ginning',
            self::ShearingServices => 'Shearing Services',
            self::AerialAgriculturalServices => 'Aerial Agricultural Services',
            self::ServicesToAgricultureNec => 'Services to Agriculture n.e.c.',
            self::HuntingTrapping => 'Hunting & Trapping',
            self::Forestry => 'Forestry',
            self::Logging => 'Logging',
            self::ServicesToForestry => 'Services to Forestry',
            self::RockLobsterFishing => 'Rock Lobster Fishing',
            self::PrawnFishing => 'Prawn Fishing',
            self::FinfishTrawling => 'Finfish Trawling',
            self::SquidJigging => 'Squid Jigging',
            self::LineFishing => 'Line Fishing',
            self::MarineFishingNec => 'Marine Fishing n.e.c.',
            self::Aquaculture => 'Aquaculture',
            self::MiningAndServicesToMiningIndustry => 'Mining and services to mining industry',
            self::BlackCoalMining => 'Black Coal Mining',
            self::BrownCoalMining => 'Brown Coal Mining',
            self::OilGasExtraction => 'Oil & Gas Extraction',
            self::IronOreMining => 'Iron Ore Mining',
            self::BauxiteMining => 'Bauxite Mining',
            self::CopperOreMining => 'Copper Ore Mining',
            self::GoldOreMining => 'Gold Ore Mining',
            self::MineralSandMining => 'Mineral Sand Mining',
            self::NickelOreMining => 'Nickel Ore Mining',
            self::SilverLeadZincOreMining => 'Silver-Lead-Zinc Ore Mining',
            self::MetalOreMiningNec => 'Metal Ore Mining n.e.c.',
            self::GravelSandQuarrying => 'Gravel & Sand Quarrying',
            self::ConstructionMaterialMiningNec => 'Construction Material Mining n.e.c.',
            self::OtherMining => 'Other Mining',
            self::PetroleumExplorationOwnAccount => 'Petroleum Exploration (Own Account)',
            self::PetroleumExplorationServices => 'Petroleum Exploration Services',
            self::MineralExplorationOwnAccount => 'Mineral Exploration (Own Account)',
            self::MineralExplorationServices => 'Mineral Exploration Services',
            self::OtherMiningServices => 'Other Mining Services',
            self::Manufacturing => 'Manufacturing',
            self::MeatProcessing => 'Meat Processing',
            self::PoultryProcessing => 'Poultry Processing',
            self::BaconHamSmallgoodManufacturing => 'Bacon, Ham & Smallgood Manufacturing',
            self::MilkCreamProcessing => 'Milk & Cream Processing',
            self::IceCreamManufacturing => 'Ice Cream Manufacturing',
            self::DairyProductManufacturingNec => 'Dairy Product Manufacturing n.e.c.',
            self::FruitVegetableProcessing => 'Fruit & Vegetable Processing',
            self::OilFatManufacturing => 'Oil & Fat Manufacturing',
            self::FlourMillProductManufacturing => 'Flour Mill Product Manufacturing',
            self::CerealFoodBakingMixManufacturing => 'Cereal Food & Baking Mix Manufacturing',
            self::BreadManufacturing => 'Bread Manufacturing',
            self::CakePastryManufacturing => 'Cake & Pastry Manufacturing',
            self::BiscuitManufacturing => 'Biscuit Manufacturing',
            self::SugarManufacturing => 'Sugar Manufacturing',
            self::ConfectioneryManufacturing => 'Confectionery Manufacturing',
            self::SeafoodProcessing => 'Seafood Processing',
            self::PreparedAnimalBirdFeedManufacturing => 'Prepared Animal & Bird Feed Manufacturing',
            self::FoodManufacturingNec => 'Food Manufacturing n.e.c.',
            self::SoftDrinkCordialSyrupManufacturing => 'Soft Drink, Cordial & Syrup Manufacturing',
            self::BeerMaltManufacturing => 'Beer & Malt Manufacturing',
            self::WineManufacturing => 'Wine Manufacturing',
            self::SpiritManufacturing => 'Spirit Manufacturing',
            self::TobaccoProductManufacturing => 'Tobacco Product Manufacturing',
            self::WoolScouring => 'Wool Scouring',
            self::SyntheticFibreTextileManufacturing => 'Synthetic Fibre Textile Manufacturing',
            self::CottonTextileManufacturing => 'Cotton Textile Manufacturing',
            self::WoolTextileManufacturing => 'Wool Textile Manufacturing',
            self::TextileFinishing => 'Textile Finishing',
            self::MadeUpTextileProductManufacturing => 'Made-Up Textile Product Manufacturing',
            self::TextileFloorCoveringManufacturing => 'Textile Floor Covering Manufacturing',
            self::RopeCordageTwineManufacturing => 'Rope, Cordage & Twine Manufacturing',
            self::TextileProductManufacturingNec => 'Textile Product Manufacturing n.e.c.',
            self::HosieryManufacturing => 'Hosiery Manufacturing',
            self::CardiganPulloverManufacturing => 'Cardigan & Pullover Manufacturing',
            self::KnittingMillProductManufacturingNec => 'Knitting Mill Product Manufacturing n.e.c.',
            self::MensBoysWearManufacturing => "Men's & Boys' Wear Manufacturing",
            self::WomensGirlsWearManufacturing => "Women's & Girls' Wear Manufacturing",
            self::SleepwearUnderwearInfantClothingManufacturing => 'Sleepwear, Underwear & Infant Clothing Manufacturing',
            self::ClothingManufacturingNec => 'Clothing Manufacturing n.e.c.',
            self::FootwearManufacturing => 'Footwear Manufacturing',
            self::LeatherTanningFurDressing => 'Leather Tanning & Fur Dressing',
            self::LeatherLeatherSubstituteProductManufacturing => 'Leather & Leather Substitute Product Manufacturing',
            self::LogSawmilling => 'Log Sawmilling',
            self::WoodChipping => 'Wood Chipping',
            self::TimberResawingDressing => 'Timber Resawing & Dressing',
            self::PlywoodVeneerManufacturing => 'Plywood & Veneer Manufacturing',
            self::FabricatedWoodManufacturing => 'Fabricated Wood Manufacturing',
            self::WoodenStructuralComponentManufacturing => 'Wooden Structural Component Manufacturing',
            self::WoodProductManufacturingNec => 'Wood Product Manufacturing n.e.c.',
            self::PulpPaperPaperboardManufacturing => 'Pulp, Paper & Paperboard Manufacturing',
            self::SolidPaperboardContainerManufacturing => 'Solid Paperboard Container Manufacturing',
            self::CorrugatedPaperboardContainerManufacturing => 'Corrugated Paperboard Container Manufacturing',
            self::PaperBagSackManufacturing => 'Paper Bag & Sack Manufacturing',
            self::PaperPaperProductManufacturingNec => 'Paper & Paper Product Manufacturing n.e.c.',
            self::PaperStationeryManufacturing => 'Paper Stationery Manufacturing',
            self::Printing => 'Printing',
            self::ServicesToPrinting => 'Services to Printing',
            self::NewspaperPrintingOrPublishing => 'Newspaper Printing or Publishing',
            self::OtherPeriodicalPublishing => 'Other Periodical Publishing',
            self::BookOtherPublishing => 'Book & Other Publishing',
            self::RecordedMediaManufacturingPublishing => 'Recorded Media Manufacturing & Publishing',
            self::PetroleumRefining => 'Petroleum Refining',
            self::PetroleumCoalProductManufacturingNec => 'Petroleum & Coal Product Manufacturing n.e.c.',
            self::FertiliserManufacturing => 'Fertiliser Manufacturing',
            self::IndustrialGasManufacturing => 'Industrial Gas Manufacturing',
            self::SyntheticResinManufacturing => 'Synthetic Resin Manufacturing',
            self::OrganicIndustrialChemicalManufacturingNec => 'Organic Industrial Chemical Manufacturing n.e.c.',
            self::InorganicIndustrialChemicalManufacturingNec => 'Inorganic Industrial Chemical Manufacturing n.e.c.',
            self::ExplosiveManufacturing => 'Explosive Manufacturing',
            self::PaintManufacturing => 'Paint Manufacturing',
            self::MedicinalPharmaceuticalProductManufacturing => 'Medicinal & Pharmaceutical Product Manufacturing',
            self::PesticideManufacturing => 'Pesticide Manufacturing',
            self::SoapOtherDetergentManufacturing => 'Soap & Other Detergent Manufacturing',
            self::CosmeticToiletryPreparationManufacturing => 'Cosmetic & Toiletry Preparation Manufacturing',
            self::InkManufacturing => 'Ink Manufacturing',
            self::ChemicalProductManufacturingNec => 'Chemical Product Manufacturing n.e.c.',
            self::RubberTyreManufacturing => 'Rubber Tyre Manufacturing',
            self::RubberProductManufacturingNec => 'Rubber Product Manufacturing n.e.c.',
            self::PlasticBlowMouldedProductManufacturing => 'Plastic Blow Moulded Product Manufacturing',
            self::PlasticExtrudedProductManufacturing => 'Plastic Extruded Product Manufacturing',
            self::PlasticBagFilmProductManufacturing => 'Plastic Bag & Film Product Manufacturing',
            self::PlasticProductRigidReinforcedManufacturing => 'Plastic Product Rigid Reinforced Manufacturing',
            self::PlasticFoamProductManufacturing => 'Plastic Foam Product Manufacturing',
            self::PlasticInjectionManufacturingMouldedProduct => 'Plastic Injection Manufacturing Moulded Product',
            self::GlassGlassProductManufacturing => 'Glass & Glass Product Manufacturing',
            self::ClayBrickManufacturing => 'Clay Brick Manufacturing',
            self::CeramicProductManufacturing => 'Ceramic Product Manufacturing',
            self::CeramicTilePipeManufacturing => 'Ceramic Tile & Pipe Manufacturing',
            self::CeramicProductManufacturingNec => 'Ceramic Product Manufacturing n.e.c.',
            self::CementLimeManufacturing => 'Cement & Lime Manufacturing',
            self::PlasterProductManufacturing => 'Plaster Product Manufacturing',
            self::ConcreteSlurryManufacturing => 'Concrete Slurry Manufacturing',
            self::ConcretePipeBoxCulvertManufacturing => 'Concrete Pipe & Box Culvert Manufacturing',
            self::ConcreteProductManufacturingNec => 'Concrete Product Manufacturing n.e.c.',
            self::NonMetallicMineralProductManufacturingNec => 'Non-Metallic Mineral Product Manufacturing n.e.c.',
            self::BasicIronSteelManufacturing => 'Basic Iron & Steel Manufacturing',
            self::IronSteelCastingForging => 'Iron & Steel Casting & Forging',
            self::SteelPipeTubeManufacturing => 'Steel Pipe & Tube Manufacturing',
            self::AluminaProduction => 'Alumina Production',
            self::AluminiumSmelting => 'Aluminium Smelting',
            self::CopperSilverLeadZincSmeltingRefining => 'Copper, Silver, Lead & Zinc Smelting, Refining',
            self::BasicNonFerrousMetalManufacturingNec => 'Basic Non-ferrous Metal Manufacturing n.e.c.',
            self::AluminiumRollingsDrawingExtruding => 'Aluminium Rollings, Drawing, Extruding',
            self::NonFerrousMetalRollingDrawingExtrudingNec => 'Non-Ferrous Metal Rolling, Drawing, Extruding n.e.c.',
            self::NonFerrousMetalCasting => 'Non-Ferrous Metal Casting',
            self::StructuralSteelFabricating => 'Structural Steel Fabricating',
            self::ArchitecturalAluminiumProductManufacturing => 'Architectural Aluminium Product Manufacturing',
            self::StructuralMetalProductManufacturingNec => 'Structural Metal Product Manufacturing n.e.c.',
            self::MetalContainerManufacturing => 'Metal Container Manufacturing',
            self::SheetMetalProductManufacturingNec => 'Sheet Metal Product Manufacturing n.e.c.',
            self::HandToolGeneralHardwareManufacturing => 'Hand Tool & General Hardware Manufacturing',
            self::SpringWireProductManufacturing => 'Spring & Wire Product Manufacturing',
            self::NutBoltScrewRivetManufacturing => 'Nut, Bolt, Screw & Rivet Manufacturing',
            self::MetalCoatingFinishing => 'Metal Coating & Finishing',
            self::NonFerrousPipeFittingManufacturing => 'Non-Ferrous Pipe Fitting Manufacturing',
            self::FabricatedMetalProductManufacturingNec => 'Fabricated Metal Product Manufacturing n.e.c.',
            self::MotorVehicleManufacturing => 'Motor Vehicle Manufacturing',
            self::MotorVehicleBodyManufacturing => 'Motor Vehicle Body Manufacturing',
            self::AutomotiveElectricalInstrumentManufacturing => 'Automotive Electrical & Instrument Manufacturing',
            self::AutomotiveComponentManufacturingNec => 'Automotive Component Manufacturing n.e.c.',
            self::Shipbuilding => 'Shipbuilding',
            self::Boatbuilding => 'Boatbuilding',
            self::RailwayEquipmentManufacturing => 'Railway Equipment Manufacturing',
            self::AircraftManufacturing => 'Aircraft Manufacturing',
            self::TransportEquipmentManufacturingNec => 'Transport Equipment Manufacturing n.e.c.',
            self::PhotographicOpticalGoodManufacturing => 'Photographic & Optical Good Manufacturing',
            self::MedicalSurgicalEquipmentManufacturing => 'Medical & Surgical Equipment Manufacturing',
            self::ProfessionalScientificEquipmentManufacturingNec => 'Professional & Scientific Equipment Manufacturing n.e.c.',
            self::ComputerBusinessMachineManufacturing => 'Computer & Business Machine Manufacturing',
            self::TelecommunicationBroadcastingTransceivingEquipment => 'Telecommunication, Broadcasting & Transceiving Equipment',
            self::ElectronicEquipmentManufacturingNec => 'Electronic Equipment Manufacturing n.e.c.',
            self::HouseholdApplianceManufacturing => 'Household Appliance Manufacturing',
            self::ElectricCableWireManufacturing => 'Electric Cable & Wire Manufacturing',
            self::BatteryManufacturing => 'Battery Manufacturing',
            self::ElectricLightSignManufacturing => 'Electric Light & Sign Manufacturing',
            self::ElectricalEquipmentManufacturingNec => 'Electrical Equipment Manufacturing n.e.c.',
            self::AgriculturalMachineryManufacturing => 'Agricultural Machinery Manufacturing',
            self::MiningConstructionMachineryManufacturing => 'Mining & Construction Machinery Manufacturing',
            self::FoodProcessingMachineryManufacturing => 'Food Processing Machinery Manufacturing',
            self::MachineToolPartManufacturing => 'Machine Tool & Part Manufacturing',
            self::LiftingMaterialHandlingEquipmentManufacturing => 'Lifting & Material Handling Equipment Manufacturing',
            self::PumpCompressorManufacturing => 'Pump & Compressor Manufacturing',
            self::CommercialSpaceHeatingCoolingEquipmentManufacturing => 'Commercial Space Heating & Cooling Equipment Manufacturing',
            self::IndustrialMachineryEquipmentManufacturingNec => 'Industrial Machinery & Equipment Manufacturing n.e.c.',
            self::PrefabricatedMetalBuildingManufacturing => 'Prefabricated Metal Building Manufacturing',
            self::PrefabricatedBuildingManufacturingNec => 'Prefabricated Building Manufacturing n.e.c.',
            self::WoodenFurnitureUpholsteredSeatManufacturing => 'Wooden Furniture & Upholstered Seat Manufacturing',
            self::SheetMetalFurnitureManufacturing => 'Sheet Metal Furniture Manufacturing',
            self::MattressManufacturingExceptRubber => 'Mattress Manufacturing (Except Rubber )',
            self::FurnitureManufacturingNec => 'Furniture Manufacturing n.e.c.',
            self::JewellerySilverwareManufacturing => 'Jewellery & Silverware Manufacturing',
            self::ToySportingGoodManufacturing => 'Toy & Sporting Good Manufacturing',
            self::ManufacturingNec => 'Manufacturing n.e.c.',
            self::UtilitiesElectricityGasAndWater => 'Utilities: Electricity, gas and water',
            self::ElectricitySupply => 'Electricity Supply',
            self::GasSupply => 'Gas Supply',
            self::WaterSupply => 'Water Supply',
            self::SewerageDrainageServices => 'Sewerage & Drainage Services',
            self::Construction => 'Construction',
            self::HouseConstruction => 'House Construction',
            self::ResidentialBuildingConstructionNec => 'Residential Building Construction n.e.c.',
            self::NonResidentialBuildingConstruction => 'Non-Residential Building Construction',
            self::IndustrialBuildingConstruction => 'Industrial Building Construction',
            self::RetailBuildingConstruction => 'Retail Building Construction',
            self::HotelResortBuildingConstruction => 'Hotel/Resort Building Construction',
            self::CommercialBuildingConstruction => 'Commercial Building Construction',
            self::RoadBridgeConstruction => 'Road & Bridge Construction',
            self::NonBuildingConstructionNec => 'Non-Building Construction n.e.c',
            self::SitePreparationServices => 'Site Preparation Services',
            self::ConcretingServices => 'Concreting Services',
            self::BricklayingServices => 'Bricklaying Services',
            self::RoofingServices => 'Roofing Services',
            self::StructuralSteelErectionServices => 'Structural Steel Erection Services',
            self::PlumbingServices => 'Plumbing Services',
            self::ElectricalServices => 'Electrical Services',
            self::AirConditioningHeatingServices => 'Air Conditioning & Heating Services',
            self::FireSecuritySystemServices => 'Fire & Security System Services',
            self::PlasteringCeilingServices => 'Plastering & Ceiling Services',
            self::CarpentryServices => 'Carpentry Services',
            self::TilingCarpetingServices => 'Tiling & Carpeting Services',
            self::PaintingDecoratingServices => 'Painting & Decorating Services',
            self::GlazingServices => 'Glazing Services',
            self::LandscapingServices => 'Landscaping Services',
            self::ConstructionServicesNec => 'Construction Services n.e.c.',
            self::WholesaleAndRetailTrade => 'Wholesale and retail trade',
            self::WoolWholesaling => 'Wool Wholesaling',
            self::CerealGrainWholesaling => 'Cereal Grain Wholesaling',
            self::FarmProduceSuppliesWholesalingNec => 'Farm Produce & Supplies Wholesaling n.e.c.',
            self::PetroleumProductWholesaling => 'Petroleum Product Wholesaling',
            self::MetalMineralWholesaling => 'Metal & Mineral Wholesaling',
            self::ChemicalWholesaling => 'Chemical Wholesaling',
            self::TimberWholesaling => 'Timber Wholesaling',
            self::BuildersSuppliesWholesalingNec => 'Builders Supplies Wholesaling n.e.c.',
            self::FarmConstructionMachineryWholesaling => 'Farm & Construction Machinery Wholesaling',
            self::ProfessionalEquipmentWholesaling => 'Professional Equipment Wholesaling',
            self::ComputerWholesaling => 'Computer Wholesaling',
            self::BusinessMachineWholesalingNec => 'Business Machine Wholesaling n.e.c.',
            self::ElectricalElectronicEquipmentWholesalingNec => 'Electrical & Electronic Equipment Wholesaling n.e.c.',
            self::MachineryEquipmentWholesalingNec => 'Machinery & Equipment Wholesaling n.e.c.',
            self::CarWholesaling => 'Car Wholesaling',
            self::CommercialVehicleWholesaling => 'Commercial Vehicle Wholesaling',
            self::MotorVehicleNewPartDealing => 'Motor Vehicle New Part Dealing',
            self::MotorVehicleDismantlingUsedPartDealing => 'Motor Vehicle Dismantling & Used Part Dealing',
            self::MeatWholesaling => 'Meat Wholesaling',
            self::PoultrySmallgoodWholesaling => 'Poultry & Smallgood Wholesaling',
            self::DairyProduceWholesaling => 'Dairy Produce Wholesaling',
            self::FishWholesaling => 'Fish Wholesaling',
            self::FruitVegetableWholesaling => 'Fruit & Vegetable Wholesaling',
            self::ConfectionerySoftDrinkWholesaling => 'Confectionery & Soft Drink Wholesaling',
            self::LiquorWholesaling => 'Liquor Wholesaling',
            self::TobaccoProductWholesaling => 'Tobacco Product Wholesaling',
            self::GroceryWholesalingNec => 'Grocery Wholesaling n.e.c.',
            self::TextileProductWholesaling => 'Textile Product Wholesaling',
            self::ClothingWholesaling => 'Clothing Wholesaling',
            self::FootwearWholesaling => 'Footwear Wholesaling',
            self::HouseholdApplianceWholesaling => 'Household Appliance Wholesaling',
            self::FurnitureWholesaling => 'Furniture Wholesaling',
            self::FloorCoveringWholesaling => 'Floor Covering Wholesaling',
            self::HouseholdGoodWholesalingNec => 'Household Good Wholesaling n.e.c.',
            self::PhotographicEquipmentWholesaling => 'Photographic Equipment Wholesaling',
            self::JewelleryWatchWholesaling => 'Jewellery & Watch Wholesaling',
            self::ToySportingGoodWholesaling => 'Toy & Sporting Good Wholesaling',
            self::BookMagazineWholesaling => 'Book & Magazine Wholesaling',
            self::PaperProductWholesaling => 'Paper Product Wholesaling',
            self::PharmaceuticalToiletryWholesaling => 'Pharmaceutical & Toiletry Wholesaling',
            self::WholesalingNec => 'Wholesaling n.e.c.',
            self::SupermarketGroceryStores => 'Supermarket & Grocery Stores',
            self::FreshMeatFishPoultryRetailing => 'Fresh Meat, Fish & Poultry Retailing',
            self::FruitVegetableRetailing => 'Fruit & Vegetable Retailing',
            self::LiquorRetailing => 'Liquor Retailing',
            self::BreadCakeRetailing => 'Bread & Cake Retailing',
            self::TakeawayFoodRetailing => 'Takeaway Food Retailing',
            self::MilkVending => 'Milk Vending',
            self::SpecialisedFoodRetailingNec => 'Specialised Food Retailing n.e.c.',
            self::DepartmentStores => 'Department Stores',
            self::ClothingRetailing => 'Clothing Retailing',
            self::FootwearRetailing => 'Footwear Retailing',
            self::FabricOtherSoftGoodRetailing => 'Fabric & Other Soft Good Retailing',
            self::FurnitureRetailing => 'Furniture Retailing',
            self::FloorCoveringRetailing => 'Floor Covering Retailing',
            self::DomesticHardwareHousewareRetailing => 'Domestic Hardware & Houseware Retailing',
            self::DomesticApplianceRetailing => 'Domestic Appliance Retailing',
            self::RecordedMusicRetailing => 'Recorded Music Retailing',
            self::SportCampingEquipmentRetailing => 'Sport & Camping Equipment Retailing',
            self::ToyGameRetailing => 'Toy & Game Retailing',
            self::NewspaperBookStationeryRetailing => 'Newspaper, Book & Stationery Retailing',
            self::PhotographicEquipmentRetailing => 'Photographic Equipment Retailing',
            self::MarineEquipmentRetailing => 'Marine Equipment Retailing',
            self::PharmaceuticalCosmeticToiletryRetailing => 'Pharmaceutical, Cosmetic & Toiletry Retailing',
            self::AntiqueUsedGoodRetailing => 'Antique & Used Good Retailing',
            self::GardenEquipmentRetailing => 'Garden Equipment Retailing',
            self::FlowerRetailing => 'Flower Retailing',
            self::WatchJewelleryRetailing => 'Watch & Jewellery Retailing',
            self::RetailingNec => 'Retailing n.e.c.',
            self::HouseholdEquipmentRepairServicesElectrical => 'Household Equipment Repair Services (Electrical)',
            self::HouseholdEquipmentRepairServicesNec => 'Household Equipment Repair Services n.e.c.',
            self::ServiceStationsAndMechanicalWorkshops => 'Service stations and mechanical workshops',
            self::CarRetailing => 'Car Retailing',
            self::MotorCycleDealing => 'Motor Cycle Dealing',
            self::TrailerCaravanDealing => 'Trailer & Caravan Dealing',
            self::AutomotiveFuelRetailing => 'Automotive Fuel Retailing',
            self::AutomotiveElectricalServices => 'Automotive Electrical Services',
            self::SmashRepairing => 'Smash Repairing',
            self::TyreRetailing => 'Tyre Retailing',
            self::AutomotiveRepairServicesNec => 'Automotive Repair & Services n.e.c.',
            self::Accommodation => 'Accommodation',
            self::PubsTavernsBars => 'Pubs, Taverns & Bars',
            self::CafesRestaurants => 'Cafes & Restaurants',
            self::ClubsHospitality => 'Clubs (Hospitality)',
            self::TransportAndStorage => 'Transport and storage',
            self::RoadFreightTransport => 'Road Freight Transport',
            self::LongDistanceBusTransport => 'Long Distance Bus Transport',
            self::ShortDistanceBusTransportIncludingTramway => 'Short Distance Bus Transport (including Tramway)',
            self::TaxiOtherRoadPassengerTransport => 'Taxi & Other Road Passenger Transport',
            self::RailTransport => 'Rail Transport',
            self::InternationalSeaTransport => 'International Sea Transport',
            self::CoastalWaterTransport => 'Coastal Water Transport',
            self::InlandWaterTransport => 'Inland Water Transport',
            self::ScheduledInternationalAirTransport => 'Scheduled International Air Transport',
            self::ScheduledDomesticAirTransport => 'Scheduled Domestic Air Transport',
            self::AirSpaceTransport => 'Air & Space Transport',
            self::NonScheduleAirSpaceTransport => 'Non-Schedule Air & Space Transport',
            self::PipelineTransport => 'Pipeline Transport',
            self::TransportNec => 'Transport n.e.c.',
            self::ParkingServices => 'Parking Services',
            self::ServicesToRoadTransportNec => 'Services to Road Transport n.e.c.',
            self::Stevedoring => 'Stevedoring',
            self::WaterTransportTerminals => 'Water Transport Terminals',
            self::PortOperators => 'Port Operators',
            self::ServicesToWaterTransportNec => 'Services to Water Transport n.e.c.',
            self::ServicesToAirTransport => 'Services to Air Transport',
            self::TravelAgencyServices => 'Travel Agency Services',
            self::RoadFreightForwarding => 'Road Freight Forwarding',
            self::FreightForwardingExceptRoad => 'Freight Forwarding (except Road)',
            self::CustomsAgencyServices => 'Customs Agency Services',
            self::ServicesToTransportNec => 'Services to Transport n.e.c.',
            self::GrainStorage => 'Grain Storage',
            self::StorageNec => 'Storage n.e.c.',
            self::Communications => 'Communications',
            self::PostalServices => 'Postal Services',
            self::CourierServices => 'Courier Services',
            self::TelecommunicationServices => 'Telecommunication Services',
            self::FinancialServicesProfessionalConsultingServicesRealEstateAgents => 'Financial Services, professional consulting services, real estate agents',
            self::CentralBank => 'Central Bank',
            self::Banks => 'Banks',
            self::BuildingSocieties => 'Building Societies',
            self::CreditUnions => 'Credit Unions',
            self::MoneyMarketDealers => 'Money Market Dealers',
            self::DepositTakingFinanciersNec => 'Deposit Taking Financiers n.e.c.',
            self::OtherFinanciers => 'Other Financiers',
            self::FinancialAssetInvestors => 'Financial Asset Investors',
            self::LifeInsurance => 'Life Insurance',
            self::SuperannuationFunds => 'Superannuation Funds',
            self::HealthInsurance => 'Health Insurance',
            self::GeneralInsurance => 'General Insurance',
            self::FinancialAssetBrokingServices => 'Financial Asset Broking Services',
            self::ServicesToFinanceInvestmentNec => 'Services to Finance & Investment n.e.c.',
            self::ServicesToInsurance => 'Services to Insurance',
            self::ResidentialPropertyOperatorsOrInvestors => 'Residential Property Operators or Investors',
            self::CommercialPropertyDevelopers => 'Commercial Property Developers',
            self::ResidentialPropertyDevelopers => 'Residential Property Developers',
            self::IndustrialPropertyDevelopersOrInvestors => 'Industrial Property Developers or Investors',
            self::RetailPropertyDevelopersOrInvestors => 'Retail Property Developers or Investors',
            self::HotelResortPropertyDevelopersOrInvestors => 'Hotel/Resort Property Developers or Investors',
            self::CommercialPropertyDevelopersOrInvestors => 'Commercial Property Developers or Investors',
            self::NonResidentialPropertyOperatorsDevelopersOrInvestors => 'Non-Residential Property Operators, Developers or Investors',
            self::RealEstateAgents => 'Real Estate Agents',
            self::NonFinancialAssetInvestors => 'Non-Financial Asset Investors',
            self::MotorVehicleHiring => 'Motor Vehicle Hiring',
            self::OtherTransportEquipmentLeasing => 'Other Transport Equipment Leasing',
            self::PlantHiringOrLeasing => 'Plant Hiring or Leasing',
            self::ScientificResearch => 'Scientific Research',
            self::ArchitecturalServices => 'Architectural Services',
            self::SurveyingServices => 'Surveying Services',
            self::ConsultingEngineeringServices => 'Consulting Engineering Services',
            self::TechnicalServicesNec => 'Technical Services n.e.c.',
            self::DataProcessingServices => 'Data Processing Services',
            self::InformationStorageRetrievalServices => 'Information Storage & Retrieval Services',
            self::ComputerMaintenanceServices => 'Computer Maintenance Services',
            self::ComputerConsultancyServices => 'Computer Consultancy Services',
            self::LegalServices => 'Legal Services',
            self::AccountingServices => 'Accounting Services',
            self::AdvertisingServices => 'Advertising Services',
            self::CommercialArtDisplayServices => 'Commercial Art & Display Services',
            self::MarketResearchServices => 'Market Research Services',
            self::BusinessAdministrativeServices => 'Business Administrative Services',
            self::BusinessManagementServices => 'Business Management Services',
            self::EmploymentPlacementServices => 'Employment Placement Services',
            self::ContractStaffServices => 'Contract Staff Services',
            self::SecretarialServices => 'Secretarial Services',
            self::SecurityInvestigativeServicesExceptPolice => 'Security & Investigative Services (except Police)',
            self::PestControlServices => 'Pest Control Services',
            self::CleaningServices => 'Cleaning Services',
            self::ContractPackingServicesNec => 'Contract Packing Services n.e.c.',
            self::BusinessServicesNec => 'Business Services n.e.c.',
            self::CentralGovernmentAdministration => 'Central Government Administration',
            self::StateGovernmentAdministration => 'State Government Administration',
            self::LocalGovernmentAdministration => 'Local Government Administration',
            self::Justice => 'Justice',
            self::ForeignGovernmentRepresentation => 'Foreign Government Representation',
            self::Defence => 'Defence',
            self::CommunityServicesSchoolsCharitiesNonProfitOrganisations => 'Community services, schools, charities, non-profit organisations',
            self::PreschoolEducation => 'Preschool Education',
            self::PrimaryEducation => 'Primary Education',
            self::SecondaryEducation => 'Secondary Education',
            self::CombinedPrimarySecondaryEducation => 'Combined Primary & Secondary Education',
            self::SpecialSchoolEducation => 'Special School Education',
            self::HigherEducation => 'Higher Education',
            self::TechnicalFurtherEducation => 'Technical & Further Education',
            self::OtherEducation => 'Other Education',
            self::HealthServicesDoctorsDentistsVeterinarians => 'Health services, doctors, dentists, veterinarians',
            self::HospitalsExceptPsychiatricHospitals => 'Hospitals (except Psychiatric Hospitals)',
            self::PsychiatricHospitals => 'Psychiatric Hospitals',
            self::NursingHomes => 'Nursing Homes',
            self::GeneralPracticeMedicalServices => 'General Practice Medical Services',
            self::SpecialistMedicalServices => 'Specialist Medical Services',
            self::DentalServices => 'Dental Services',
            self::PathologyServices => 'Pathology Services',
            self::OptometryOpticalDispensing => 'Optometry & Optical Dispensing',
            self::AmbulanceServices => 'Ambulance Services',
            self::CommunityHealthCentres => 'Community Health Centres',
            self::PhysiotherapyServices => 'Physiotherapy Services',
            self::ChiropracticServices => 'Chiropractic Services',
            self::HealthServicesNec => 'Health Services n.e.c.',
            self::VeterinaryServices => 'Veterinary Services',
            self::ChildCareServices => 'Child Care Services',
            self::AccommodationForTheAged => 'Accommodation for the Aged',
            self::ResidentialCareServicesNec => 'Residential Care Services n.e.c.',
            self::NonResidentialCareServicesNec => 'Non-Residential Care Services n.e.c.',
            self::RecreationalHospitalityEntertainment => 'Recreational, hospitality, entertainment',
            self::FilmVideoProduction => 'Film & Video Production',
            self::FilmVideoDistribution => 'Film & Video Distribution',
            self::MotionPictureExhibition => 'Motion Picture Exhibition',
            self::RadioServices => 'Radio Services',
            self::TelevisionServices => 'Television Services',
            self::Libraries => 'Libraries',
            self::Museums => 'Museums',
            self::ZoologicalBotanicGardens => 'Zoological & Botanic Gardens',
            self::RecreationalParksGardens => 'Recreational Parks & Gardens',
            self::MusicTheatreProduction => 'Music & Theatre Production',
            self::CreativeArts => 'Creative Arts',
            self::SoundRecordingStudios => 'Sound Recording Studios',
            self::PerformingArtsVenues => 'Performing Arts Venues',
            self::ServicesToTheArtsNec => 'Services to the Arts n.e.c.',
            self::HorseDogRacing => 'Horse & Dog Racing',
            self::SportsGroundsFacilitiesNec => 'Sports Grounds & Facilities n.e.c.',
            self::SportsServicesToSportsNec => 'Sports & Services to Sports n.e.c.',
            self::Lotteries => 'Lotteries',
            self::Casinos => 'Casinos',
            self::GamblingServicesNec => 'Gambling Services n.e.c.',
            self::OtherRecreationServices => 'Other Recreation Services',
            self::VideoHireOutlets => 'Video Hire Outlets',
            self::PersonalHouseholdGoodsHiringNec => 'Personal & Household Goods Hiring n.e.c.',
            self::LaundriesDryCleaners => 'Laundries & Dry Cleaners',
            self::PhotographicFilmProcessing => 'Photographic Film Processing',
            self::PhotographicStudios => 'Photographic Studios',
            self::FuneralDirectorsCrematoriaCemeteries => 'Funeral Directors, Crematoria & Cemeteries',
            self::GardeningServices => 'Gardening Services',
            self::HairdressingBeautySalons => 'Hairdressing & Beauty Salons',
            self::PersonalServicesNec => 'Personal Services n.e.c.',
            self::ReligiousOrganisations => 'Religious Organisations',
            self::BusinessProfessionalAssociations => 'Business & Professional Associations',
            self::LabourAssociations => 'Labour Associations',
            self::InterestGroupsNec => 'Interest Groups n.e.c.',
            self::PoliceServices => 'Police Services',
            self::CorrectiveCentres => 'Corrective Centres',
            self::FireBrigadeServices => 'Fire Brigade Services',
            self::WasteDisposalServices => 'Waste Disposal Services',
            self::PrivateHouseholdsEmployingStaff => 'Private Households Employing Staff',
            default => $this->value
        };
    }
}
