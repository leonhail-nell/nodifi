<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\CompanyApplicant;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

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

    public function label(): string
    {
        return match ($this) {
            static::AgricultureForestryFishingAndHunting => 'Agriculture, forestry, fishing and hunting',
            static::PlantNurseries => 'Plant Nurseries',
            static::CutFlowerFlowerSeedGrowing => 'Cut Flower & Flower Seed Growing',
            static::VegetableGrowing => 'Vegetable Growing',
            static::GrapeGrowing => 'Grape Growing',
            static::ApplePearGrowing => 'Apple & Pear Growing',
            static::StoneFruitGrowing => 'Stone Fruit Growing',
            static::KiwiFruitGrowing => 'Kiwi Fruit Growing',
            static::CitrusFruitGrowing => 'Citrus Fruit Growing',
            static::FruitGrowingNec => 'Fruit Growing n.e.c.',
            static::GrainGrowing => 'Grain Growing',
            static::GrainSheepFarming => 'Grain-Sheep Farming',
            static::SheepBeefCattleFarming => 'Sheep-Beef Cattle Farming',
            static::SheepFarming => 'Sheep Farming',
            static::BeefCattleFarming => 'Beef Cattle Farming',
            static::GrainBeefCattleFarming => 'Grain-Beef Cattle Farming',
            static::OilseedsGrainLegumesGrowing => 'Oilseeds & Grain Legumes Growing',
            static::DairyCattleFarming => 'Dairy Cattle Farming',
            static::PoultryFarmingMeat => 'Poultry Farming (Meat)',
            static::PoultryFarmingEggs => 'Poultry Farming (Eggs)',
            static::PigFarming => 'Pig Farming',
            static::HorseFarming => 'Horse Farming',
            static::DeerFarming => 'Deer Farming',
            static::LivestockFarmingNec => 'Livestock Farming n.e.c.',
            static::SugarCaneGrowing => 'Sugar Cane Growing',
            static::CottonGrowing => 'Cotton Growing',
            static::CropPlantGrowingNec => 'Crop & Plant Growing n.e.c.',
            static::CottonGinning => 'Cotton Ginning',
            static::ShearingServices => 'Shearing Services',
            static::AerialAgriculturalServices => 'Aerial Agricultural Services',
            static::ServicesToAgricultureNec => 'Services to Agriculture n.e.c.',
            static::HuntingTrapping => 'Hunting & Trapping',
            static::Forestry => 'Forestry',
            static::Logging => 'Logging',
            static::ServicesToForestry => 'Services to Forestry',
            static::RockLobsterFishing => 'Rock Lobster Fishing',
            static::PrawnFishing => 'Prawn Fishing',
            static::FinfishTrawling => 'Finfish Trawling',
            static::SquidJigging => 'Squid Jigging',
            static::LineFishing => 'Line Fishing',
            static::MarineFishingNec => 'Marine Fishing n.e.c.',
            static::Aquaculture => 'Aquaculture',
            static::MiningAndServicesToMiningIndustry => 'Mining and services to mining industry',
            static::BlackCoalMining => 'Black Coal Mining',
            static::BrownCoalMining => 'Brown Coal Mining',
            static::OilGasExtraction => 'Oil & Gas Extraction',
            static::IronOreMining => 'Iron Ore Mining',
            static::BauxiteMining => 'Bauxite Mining',
            static::CopperOreMining => 'Copper Ore Mining',
            static::GoldOreMining => 'Gold Ore Mining',
            static::MineralSandMining => 'Mineral Sand Mining',
            static::NickelOreMining => 'Nickel Ore Mining',
            static::SilverLeadZincOreMining => 'Silver-Lead-Zinc Ore Mining',
            static::MetalOreMiningNec => 'Metal Ore Mining n.e.c.',
            static::GravelSandQuarrying => 'Gravel & Sand Quarrying',
            static::ConstructionMaterialMiningNec => 'Construction Material Mining n.e.c.',
            static::OtherMining => 'Other Mining',
            static::PetroleumExplorationOwnAccount => 'Petroleum Exploration (Own Account)',
            static::PetroleumExplorationServices => 'Petroleum Exploration Services',
            static::MineralExplorationOwnAccount => 'Mineral Exploration (Own Account)',
            static::MineralExplorationServices => 'Mineral Exploration Services',
            static::OtherMiningServices => 'Other Mining Services',
            static::Manufacturing => 'Manufacturing',
            static::MeatProcessing => 'Meat Processing',
            static::PoultryProcessing => 'Poultry Processing',
            static::BaconHamSmallgoodManufacturing => 'Bacon, Ham & Smallgood Manufacturing',
            static::MilkCreamProcessing => 'Milk & Cream Processing',
            static::IceCreamManufacturing => 'Ice Cream Manufacturing',
            static::DairyProductManufacturingNec => 'Dairy Product Manufacturing n.e.c.',
            static::FruitVegetableProcessing => 'Fruit & Vegetable Processing',
            static::OilFatManufacturing => 'Oil & Fat Manufacturing',
            static::FlourMillProductManufacturing => 'Flour Mill Product Manufacturing',
            static::CerealFoodBakingMixManufacturing => 'Cereal Food & Baking Mix Manufacturing',
            static::BreadManufacturing => 'Bread Manufacturing',
            static::CakePastryManufacturing => 'Cake & Pastry Manufacturing',
            static::BiscuitManufacturing => 'Biscuit Manufacturing',
            static::SugarManufacturing => 'Sugar Manufacturing',
            static::ConfectioneryManufacturing => 'Confectionery Manufacturing',
            static::SeafoodProcessing => 'Seafood Processing',
            static::PreparedAnimalBirdFeedManufacturing => 'Prepared Animal & Bird Feed Manufacturing',
            static::FoodManufacturingNec => 'Food Manufacturing n.e.c.',
            static::SoftDrinkCordialSyrupManufacturing => 'Soft Drink, Cordial & Syrup Manufacturing',
            static::BeerMaltManufacturing => 'Beer & Malt Manufacturing',
            static::WineManufacturing => 'Wine Manufacturing',
            static::SpiritManufacturing => 'Spirit Manufacturing',
            static::TobaccoProductManufacturing => 'Tobacco Product Manufacturing',
            static::WoolScouring => 'Wool Scouring',
            static::SyntheticFibreTextileManufacturing => 'Synthetic Fibre Textile Manufacturing',
            static::CottonTextileManufacturing => 'Cotton Textile Manufacturing',
            static::WoolTextileManufacturing => 'Wool Textile Manufacturing',
            static::TextileFinishing => 'Textile Finishing',
            static::MadeUpTextileProductManufacturing => 'Made-Up Textile Product Manufacturing',
            static::TextileFloorCoveringManufacturing => 'Textile Floor Covering Manufacturing',
            static::RopeCordageTwineManufacturing => 'Rope, Cordage & Twine Manufacturing',
            static::TextileProductManufacturingNec => 'Textile Product Manufacturing n.e.c.',
            static::HosieryManufacturing => 'Hosiery Manufacturing',
            static::CardiganPulloverManufacturing => 'Cardigan & Pullover Manufacturing',
            static::KnittingMillProductManufacturingNec => 'Knitting Mill Product Manufacturing n.e.c.',
            static::MensBoysWearManufacturing => "Men's & Boys' Wear Manufacturing",
            static::WomensGirlsWearManufacturing => "Women's & Girls' Wear Manufacturing",
            static::SleepwearUnderwearInfantClothingManufacturing => 'Sleepwear, Underwear & Infant Clothing Manufacturing',
            static::ClothingManufacturingNec => 'Clothing Manufacturing n.e.c.',
            static::FootwearManufacturing => 'Footwear Manufacturing',
            static::LeatherTanningFurDressing => 'Leather Tanning & Fur Dressing',
            static::LeatherLeatherSubstituteProductManufacturing => 'Leather & Leather Substitute Product Manufacturing',
            static::LogSawmilling => 'Log Sawmilling',
            static::WoodChipping => 'Wood Chipping',
            static::TimberResawingDressing => 'Timber Resawing & Dressing',
            static::PlywoodVeneerManufacturing => 'Plywood & Veneer Manufacturing',
            static::FabricatedWoodManufacturing => 'Fabricated Wood Manufacturing',
            static::WoodenStructuralComponentManufacturing => 'Wooden Structural Component Manufacturing',
            static::WoodProductManufacturingNec => 'Wood Product Manufacturing n.e.c.',
            static::PulpPaperPaperboardManufacturing => 'Pulp, Paper & Paperboard Manufacturing',
            static::SolidPaperboardContainerManufacturing => 'Solid Paperboard Container Manufacturing',
            static::CorrugatedPaperboardContainerManufacturing => 'Corrugated Paperboard Container Manufacturing',
            static::PaperBagSackManufacturing => 'Paper Bag & Sack Manufacturing',
            static::PaperPaperProductManufacturingNec => 'Paper & Paper Product Manufacturing n.e.c.',
            static::PaperStationeryManufacturing => 'Paper Stationery Manufacturing',
            static::Printing => 'Printing',
            static::ServicesToPrinting => 'Services to Printing',
            static::NewspaperPrintingOrPublishing => 'Newspaper Printing or Publishing',
            static::OtherPeriodicalPublishing => 'Other Periodical Publishing',
            static::BookOtherPublishing => 'Book & Other Publishing',
            static::RecordedMediaManufacturingPublishing => 'Recorded Media Manufacturing & Publishing',
            static::PetroleumRefining => 'Petroleum Refining',
            static::PetroleumCoalProductManufacturingNec => 'Petroleum & Coal Product Manufacturing n.e.c.',
            static::FertiliserManufacturing => 'Fertiliser Manufacturing',
            static::IndustrialGasManufacturing => 'Industrial Gas Manufacturing',
            static::SyntheticResinManufacturing => 'Synthetic Resin Manufacturing',
            static::OrganicIndustrialChemicalManufacturingNec => 'Organic Industrial Chemical Manufacturing n.e.c.',
            static::InorganicIndustrialChemicalManufacturingNec => 'Inorganic Industrial Chemical Manufacturing n.e.c.',
            static::ExplosiveManufacturing => 'Explosive Manufacturing',
            static::PaintManufacturing => 'Paint Manufacturing',
            static::MedicinalPharmaceuticalProductManufacturing => 'Medicinal & Pharmaceutical Product Manufacturing',
            static::PesticideManufacturing => 'Pesticide Manufacturing',
            static::SoapOtherDetergentManufacturing => 'Soap & Other Detergent Manufacturing',
            static::CosmeticToiletryPreparationManufacturing => 'Cosmetic & Toiletry Preparation Manufacturing',
            static::InkManufacturing => 'Ink Manufacturing',
            static::ChemicalProductManufacturingNec => 'Chemical Product Manufacturing n.e.c.',
            static::RubberTyreManufacturing => 'Rubber Tyre Manufacturing',
            static::RubberProductManufacturingNec => 'Rubber Product Manufacturing n.e.c.',
            static::PlasticBlowMouldedProductManufacturing => 'Plastic Blow Moulded Product Manufacturing',
            static::PlasticExtrudedProductManufacturing => 'Plastic Extruded Product Manufacturing',
            static::PlasticBagFilmProductManufacturing => 'Plastic Bag & Film Product Manufacturing',
            static::PlasticProductRigidReinforcedManufacturing => 'Plastic Product Rigid Reinforced Manufacturing',
            static::PlasticFoamProductManufacturing => 'Plastic Foam Product Manufacturing',
            static::PlasticInjectionManufacturingMouldedProduct => 'Plastic Injection Manufacturing Moulded Product',
            static::GlassGlassProductManufacturing => 'Glass & Glass Product Manufacturing',
            static::ClayBrickManufacturing => 'Clay Brick Manufacturing',
            static::CeramicProductManufacturing => 'Ceramic Product Manufacturing',
            static::CeramicTilePipeManufacturing => 'Ceramic Tile & Pipe Manufacturing',
            static::CeramicProductManufacturingNec => 'Ceramic Product Manufacturing n.e.c.',
            static::CementLimeManufacturing => 'Cement & Lime Manufacturing',
            static::PlasterProductManufacturing => 'Plaster Product Manufacturing',
            static::ConcreteSlurryManufacturing => 'Concrete Slurry Manufacturing',
            static::ConcretePipeBoxCulvertManufacturing => 'Concrete Pipe & Box Culvert Manufacturing',
            static::ConcreteProductManufacturingNec => 'Concrete Product Manufacturing n.e.c.',
            static::NonMetallicMineralProductManufacturingNec => 'Non-Metallic Mineral Product Manufacturing n.e.c.',
            static::BasicIronSteelManufacturing => 'Basic Iron & Steel Manufacturing',
            static::IronSteelCastingForging => 'Iron & Steel Casting & Forging',
            static::SteelPipeTubeManufacturing => 'Steel Pipe & Tube Manufacturing',
            static::AluminaProduction => 'Alumina Production',
            static::AluminiumSmelting => 'Aluminium Smelting',
            static::CopperSilverLeadZincSmeltingRefining => 'Copper, Silver, Lead & Zinc Smelting, Refining',
            static::BasicNonFerrousMetalManufacturingNec => 'Basic Non-ferrous Metal Manufacturing n.e.c.',
            static::AluminiumRollingsDrawingExtruding => 'Aluminium Rollings, Drawing, Extruding',
            static::NonFerrousMetalRollingDrawingExtrudingNec => 'Non-Ferrous Metal Rolling, Drawing, Extruding n.e.c.',
            static::NonFerrousMetalCasting => 'Non-Ferrous Metal Casting',
            static::StructuralSteelFabricating => 'Structural Steel Fabricating',
            static::ArchitecturalAluminiumProductManufacturing => 'Architectural Aluminium Product Manufacturing',
            static::StructuralMetalProductManufacturingNec => 'Structural Metal Product Manufacturing n.e.c.',
            static::MetalContainerManufacturing => 'Metal Container Manufacturing',
            static::SheetMetalProductManufacturingNec => 'Sheet Metal Product Manufacturing n.e.c.',
            static::HandToolGeneralHardwareManufacturing => 'Hand Tool & General Hardware Manufacturing',
            static::SpringWireProductManufacturing => 'Spring & Wire Product Manufacturing',
            static::NutBoltScrewRivetManufacturing => 'Nut, Bolt, Screw & Rivet Manufacturing',
            static::MetalCoatingFinishing => 'Metal Coating & Finishing',
            static::NonFerrousPipeFittingManufacturing => 'Non-Ferrous Pipe Fitting Manufacturing',
            static::FabricatedMetalProductManufacturingNec => 'Fabricated Metal Product Manufacturing n.e.c.',
            static::MotorVehicleManufacturing => 'Motor Vehicle Manufacturing',
            static::MotorVehicleBodyManufacturing => 'Motor Vehicle Body Manufacturing',
            static::AutomotiveElectricalInstrumentManufacturing => 'Automotive Electrical & Instrument Manufacturing',
            static::AutomotiveComponentManufacturingNec => 'Automotive Component Manufacturing n.e.c.',
            static::Shipbuilding => 'Shipbuilding',
            static::Boatbuilding => 'Boatbuilding',
            static::RailwayEquipmentManufacturing => 'Railway Equipment Manufacturing',
            static::AircraftManufacturing => 'Aircraft Manufacturing',
            static::TransportEquipmentManufacturingNec => 'Transport Equipment Manufacturing n.e.c.',
            static::PhotographicOpticalGoodManufacturing => 'Photographic & Optical Good Manufacturing',
            static::MedicalSurgicalEquipmentManufacturing => 'Medical & Surgical Equipment Manufacturing',
            static::ProfessionalScientificEquipmentManufacturingNec => 'Professional & Scientific Equipment Manufacturing n.e.c.',
            static::ComputerBusinessMachineManufacturing => 'Computer & Business Machine Manufacturing',
            static::TelecommunicationBroadcastingTransceivingEquipment => 'Telecommunication, Broadcasting & Transceiving Equipment',
            static::ElectronicEquipmentManufacturingNec => 'Electronic Equipment Manufacturing n.e.c.',
            static::HouseholdApplianceManufacturing => 'Household Appliance Manufacturing',
            static::ElectricCableWireManufacturing => 'Electric Cable & Wire Manufacturing',
            static::BatteryManufacturing => 'Battery Manufacturing',
            static::ElectricLightSignManufacturing => 'Electric Light & Sign Manufacturing',
            static::ElectricalEquipmentManufacturingNec => 'Electrical Equipment Manufacturing n.e.c.',
            static::AgriculturalMachineryManufacturing => 'Agricultural Machinery Manufacturing',
            static::MiningConstructionMachineryManufacturing => 'Mining & Construction Machinery Manufacturing',
            static::FoodProcessingMachineryManufacturing => 'Food Processing Machinery Manufacturing',
            static::MachineToolPartManufacturing => 'Machine Tool & Part Manufacturing',
            static::LiftingMaterialHandlingEquipmentManufacturing => 'Lifting & Material Handling Equipment Manufacturing',
            static::PumpCompressorManufacturing => 'Pump & Compressor Manufacturing',
            static::CommercialSpaceHeatingCoolingEquipmentManufacturing => 'Commercial Space Heating & Cooling Equipment Manufacturing',
            static::IndustrialMachineryEquipmentManufacturingNec => 'Industrial Machinery & Equipment Manufacturing n.e.c.',
            static::PrefabricatedMetalBuildingManufacturing => 'Prefabricated Metal Building Manufacturing',
            static::PrefabricatedBuildingManufacturingNec => 'Prefabricated Building Manufacturing n.e.c.',
            static::WoodenFurnitureUpholsteredSeatManufacturing => 'Wooden Furniture & Upholstered Seat Manufacturing',
            static::SheetMetalFurnitureManufacturing => 'Sheet Metal Furniture Manufacturing',
            static::MattressManufacturingExceptRubber => 'Mattress Manufacturing (Except Rubber )',
            static::FurnitureManufacturingNec => 'Furniture Manufacturing n.e.c.',
            static::JewellerySilverwareManufacturing => 'Jewellery & Silverware Manufacturing',
            static::ToySportingGoodManufacturing => 'Toy & Sporting Good Manufacturing',
            static::ManufacturingNec => 'Manufacturing n.e.c.',
            static::UtilitiesElectricityGasAndWater => 'Utilities: Electricity, gas and water',
            static::ElectricitySupply => 'Electricity Supply',
            static::GasSupply => 'Gas Supply',
            static::WaterSupply => 'Water Supply',
            static::SewerageDrainageServices => 'Sewerage & Drainage Services',
            static::Construction => 'Construction',
            static::HouseConstruction => 'House Construction',
            static::ResidentialBuildingConstructionNec => 'Residential Building Construction n.e.c.',
            static::NonResidentialBuildingConstruction => 'Non-Residential Building Construction',
            static::IndustrialBuildingConstruction => 'Industrial Building Construction',
            static::RetailBuildingConstruction => 'Retail Building Construction',
            static::HotelResortBuildingConstruction => 'Hotel/Resort Building Construction',
            static::CommercialBuildingConstruction => 'Commercial Building Construction',
            static::RoadBridgeConstruction => 'Road & Bridge Construction',
            static::NonBuildingConstructionNec => 'Non-Building Construction n.e.c',
            static::SitePreparationServices => 'Site Preparation Services',
            static::ConcretingServices => 'Concreting Services',
            static::BricklayingServices => 'Bricklaying Services',
            static::RoofingServices => 'Roofing Services',
            static::StructuralSteelErectionServices => 'Structural Steel Erection Services',
            static::PlumbingServices => 'Plumbing Services',
            static::ElectricalServices => 'Electrical Services',
            static::AirConditioningHeatingServices => 'Air Conditioning & Heating Services',
            static::FireSecuritySystemServices => 'Fire & Security System Services',
            static::PlasteringCeilingServices => 'Plastering & Ceiling Services',
            static::CarpentryServices => 'Carpentry Services',
            static::TilingCarpetingServices => 'Tiling & Carpeting Services',
            static::PaintingDecoratingServices => 'Painting & Decorating Services',
            static::GlazingServices => 'Glazing Services',
            static::LandscapingServices => 'Landscaping Services',
            static::ConstructionServicesNec => 'Construction Services n.e.c.',
            static::WholesaleAndRetailTrade => 'Wholesale and retail trade',
            static::WoolWholesaling => 'Wool Wholesaling',
            static::CerealGrainWholesaling => 'Cereal Grain Wholesaling',
            static::FarmProduceSuppliesWholesalingNec => 'Farm Produce & Supplies Wholesaling n.e.c.',
            static::PetroleumProductWholesaling => 'Petroleum Product Wholesaling',
            static::MetalMineralWholesaling => 'Metal & Mineral Wholesaling',
            static::ChemicalWholesaling => 'Chemical Wholesaling',
            static::TimberWholesaling => 'Timber Wholesaling',
            static::BuildersSuppliesWholesalingNec => 'Builders Supplies Wholesaling n.e.c.',
            static::FarmConstructionMachineryWholesaling => 'Farm & Construction Machinery Wholesaling',
            static::ProfessionalEquipmentWholesaling => 'Professional Equipment Wholesaling',
            static::ComputerWholesaling => 'Computer Wholesaling',
            static::BusinessMachineWholesalingNec => 'Business Machine Wholesaling n.e.c.',
            static::ElectricalElectronicEquipmentWholesalingNec => 'Electrical & Electronic Equipment Wholesaling n.e.c.',
            static::MachineryEquipmentWholesalingNec => 'Machinery & Equipment Wholesaling n.e.c.',
            static::CarWholesaling => 'Car Wholesaling',
            static::CommercialVehicleWholesaling => 'Commercial Vehicle Wholesaling',
            static::MotorVehicleNewPartDealing => 'Motor Vehicle New Part Dealing',
            static::MotorVehicleDismantlingUsedPartDealing => 'Motor Vehicle Dismantling & Used Part Dealing',
            static::MeatWholesaling => 'Meat Wholesaling',
            static::PoultrySmallgoodWholesaling => 'Poultry & Smallgood Wholesaling',
            static::DairyProduceWholesaling => 'Dairy Produce Wholesaling',
            static::FishWholesaling => 'Fish Wholesaling',
            static::FruitVegetableWholesaling => 'Fruit & Vegetable Wholesaling',
            static::ConfectionerySoftDrinkWholesaling => 'Confectionery & Soft Drink Wholesaling',
            static::LiquorWholesaling => 'Liquor Wholesaling',
            static::TobaccoProductWholesaling => 'Tobacco Product Wholesaling',
            static::GroceryWholesalingNec => 'Grocery Wholesaling n.e.c.',
            static::TextileProductWholesaling => 'Textile Product Wholesaling',
            static::ClothingWholesaling => 'Clothing Wholesaling',
            static::FootwearWholesaling => 'Footwear Wholesaling',
            static::HouseholdApplianceWholesaling => 'Household Appliance Wholesaling',
            static::FurnitureWholesaling => 'Furniture Wholesaling',
            static::FloorCoveringWholesaling => 'Floor Covering Wholesaling',
            static::HouseholdGoodWholesalingNec => 'Household Good Wholesaling n.e.c.',
            static::PhotographicEquipmentWholesaling => 'Photographic Equipment Wholesaling',
            static::JewelleryWatchWholesaling => 'Jewellery & Watch Wholesaling',
            static::ToySportingGoodWholesaling => 'Toy & Sporting Good Wholesaling',
            static::BookMagazineWholesaling => 'Book & Magazine Wholesaling',
            static::PaperProductWholesaling => 'Paper Product Wholesaling',
            static::PharmaceuticalToiletryWholesaling => 'Pharmaceutical & Toiletry Wholesaling',
            static::WholesalingNec => 'Wholesaling n.e.c.',
            static::SupermarketGroceryStores => 'Supermarket & Grocery Stores',
            static::FreshMeatFishPoultryRetailing => 'Fresh Meat, Fish & Poultry Retailing',
            static::FruitVegetableRetailing => 'Fruit & Vegetable Retailing',
            static::LiquorRetailing => 'Liquor Retailing',
            static::BreadCakeRetailing => 'Bread & Cake Retailing',
            static::TakeawayFoodRetailing => 'Takeaway Food Retailing',
            static::MilkVending => 'Milk Vending',
            static::SpecialisedFoodRetailingNec => 'Specialised Food Retailing n.e.c.',
            static::DepartmentStores => 'Department Stores',
            static::ClothingRetailing => 'Clothing Retailing',
            static::FootwearRetailing => 'Footwear Retailing',
            static::FabricOtherSoftGoodRetailing => 'Fabric & Other Soft Good Retailing',
            static::FurnitureRetailing => 'Furniture Retailing',
            static::FloorCoveringRetailing => 'Floor Covering Retailing',
            static::DomesticHardwareHousewareRetailing => 'Domestic Hardware & Houseware Retailing',
            static::DomesticApplianceRetailing => 'Domestic Appliance Retailing',
            static::RecordedMusicRetailing => 'Recorded Music Retailing',
            static::SportCampingEquipmentRetailing => 'Sport & Camping Equipment Retailing',
            static::ToyGameRetailing => 'Toy & Game Retailing',
            static::NewspaperBookStationeryRetailing => 'Newspaper, Book & Stationery Retailing',
            static::PhotographicEquipmentRetailing => 'Photographic Equipment Retailing',
            static::MarineEquipmentRetailing => 'Marine Equipment Retailing',
            static::PharmaceuticalCosmeticToiletryRetailing => 'Pharmaceutical, Cosmetic & Toiletry Retailing',
            static::AntiqueUsedGoodRetailing => 'Antique & Used Good Retailing',
            static::GardenEquipmentRetailing => 'Garden Equipment Retailing',
            static::FlowerRetailing => 'Flower Retailing',
            static::WatchJewelleryRetailing => 'Watch & Jewellery Retailing',
            static::RetailingNec => 'Retailing n.e.c.',
            static::HouseholdEquipmentRepairServicesElectrical => 'Household Equipment Repair Services (Electrical)',
            static::HouseholdEquipmentRepairServicesNec => 'Household Equipment Repair Services n.e.c.',
            static::ServiceStationsAndMechanicalWorkshops => 'Service stations and mechanical workshops',
            static::CarRetailing => 'Car Retailing',
            static::MotorCycleDealing => 'Motor Cycle Dealing',
            static::TrailerCaravanDealing => 'Trailer & Caravan Dealing',
            static::AutomotiveFuelRetailing => 'Automotive Fuel Retailing',
            static::AutomotiveElectricalServices => 'Automotive Electrical Services',
            static::SmashRepairing => 'Smash Repairing',
            static::TyreRetailing => 'Tyre Retailing',
            static::AutomotiveRepairServicesNec => 'Automotive Repair & Services n.e.c.',
            static::Accommodation => 'Accommodation',
            static::PubsTavernsBars => 'Pubs, Taverns & Bars',
            static::CafesRestaurants => 'Cafes & Restaurants',
            static::ClubsHospitality => 'Clubs (Hospitality)',
            static::TransportAndStorage => 'Transport and storage',
            static::RoadFreightTransport => 'Road Freight Transport',
            static::LongDistanceBusTransport => 'Long Distance Bus Transport',
            static::ShortDistanceBusTransportIncludingTramway => 'Short Distance Bus Transport (including Tramway)',
            static::TaxiOtherRoadPassengerTransport => 'Taxi & Other Road Passenger Transport',
            static::RailTransport => 'Rail Transport',
            static::InternationalSeaTransport => 'International Sea Transport',
            static::CoastalWaterTransport => 'Coastal Water Transport',
            static::InlandWaterTransport => 'Inland Water Transport',
            static::ScheduledInternationalAirTransport => 'Scheduled International Air Transport',
            static::ScheduledDomesticAirTransport => 'Scheduled Domestic Air Transport',
            static::AirSpaceTransport => 'Air & Space Transport',
            static::NonScheduleAirSpaceTransport => 'Non-Schedule Air & Space Transport',
            static::PipelineTransport => 'Pipeline Transport',
            static::TransportNec => 'Transport n.e.c.',
            static::ParkingServices => 'Parking Services',
            static::ServicesToRoadTransportNec => 'Services to Road Transport n.e.c.',
            static::Stevedoring => 'Stevedoring',
            static::WaterTransportTerminals => 'Water Transport Terminals',
            static::PortOperators => 'Port Operators',
            static::ServicesToWaterTransportNec => 'Services to Water Transport n.e.c.',
            static::ServicesToAirTransport => 'Services to Air Transport',
            static::TravelAgencyServices => 'Travel Agency Services',
            static::RoadFreightForwarding => 'Road Freight Forwarding',
            static::FreightForwardingExceptRoad => 'Freight Forwarding (except Road)',
            static::CustomsAgencyServices => 'Customs Agency Services',
            static::ServicesToTransportNec => 'Services to Transport n.e.c.',
            static::GrainStorage => 'Grain Storage',
            static::StorageNec => 'Storage n.e.c.',
            static::Communications => 'Communications',
            static::PostalServices => 'Postal Services',
            static::CourierServices => 'Courier Services',
            static::TelecommunicationServices => 'Telecommunication Services',
            static::FinancialServicesProfessionalConsultingServicesRealEstateAgents => 'Financial Services, professional consulting services, real estate agents',
            static::CentralBank => 'Central Bank',
            static::Banks => 'Banks',
            static::BuildingSocieties => 'Building Societies',
            static::CreditUnions => 'Credit Unions',
            static::MoneyMarketDealers => 'Money Market Dealers',
            static::DepositTakingFinanciersNec => 'Deposit Taking Financiers n.e.c.',
            static::OtherFinanciers => 'Other Financiers',
            static::FinancialAssetInvestors => 'Financial Asset Investors',
            static::LifeInsurance => 'Life Insurance',
            static::SuperannuationFunds => 'Superannuation Funds',
            static::HealthInsurance => 'Health Insurance',
            static::GeneralInsurance => 'General Insurance',
            static::FinancialAssetBrokingServices => 'Financial Asset Broking Services',
            static::ServicesToFinanceInvestmentNec => 'Services to Finance & Investment n.e.c.',
            static::ServicesToInsurance => 'Services to Insurance',
            static::ResidentialPropertyOperatorsOrInvestors => 'Residential Property Operators or Investors',
            static::CommercialPropertyDevelopers => 'Commercial Property Developers',
            static::ResidentialPropertyDevelopers => 'Residential Property Developers',
            static::IndustrialPropertyDevelopersOrInvestors => 'Industrial Property Developers or Investors',
            static::RetailPropertyDevelopersOrInvestors => 'Retail Property Developers or Investors',
            static::HotelResortPropertyDevelopersOrInvestors => 'Hotel/Resort Property Developers or Investors',
            static::CommercialPropertyDevelopersOrInvestors => 'Commercial Property Developers or Investors',
            static::NonResidentialPropertyOperatorsDevelopersOrInvestors => 'Non-Residential Property Operators, Developers or Investors',
            static::RealEstateAgents => 'Real Estate Agents',
            static::NonFinancialAssetInvestors => 'Non-Financial Asset Investors',
            static::MotorVehicleHiring => 'Motor Vehicle Hiring',
            static::OtherTransportEquipmentLeasing => 'Other Transport Equipment Leasing',
            static::PlantHiringOrLeasing => 'Plant Hiring or Leasing',
            static::ScientificResearch => 'Scientific Research',
            static::ArchitecturalServices => 'Architectural Services',
            static::SurveyingServices => 'Surveying Services',
            static::ConsultingEngineeringServices => 'Consulting Engineering Services',
            static::TechnicalServicesNec => 'Technical Services n.e.c.',
            static::DataProcessingServices => 'Data Processing Services',
            static::InformationStorageRetrievalServices => 'Information Storage & Retrieval Services',
            static::ComputerMaintenanceServices => 'Computer Maintenance Services',
            static::ComputerConsultancyServices => 'Computer Consultancy Services',
            static::LegalServices => 'Legal Services',
            static::AccountingServices => 'Accounting Services',
            static::AdvertisingServices => 'Advertising Services',
            static::CommercialArtDisplayServices => 'Commercial Art & Display Services',
            static::MarketResearchServices => 'Market Research Services',
            static::BusinessAdministrativeServices => 'Business Administrative Services',
            static::BusinessManagementServices => 'Business Management Services',
            static::EmploymentPlacementServices => 'Employment Placement Services',
            static::ContractStaffServices => 'Contract Staff Services',
            static::SecretarialServices => 'Secretarial Services',
            static::SecurityInvestigativeServicesExceptPolice => 'Security & Investigative Services (except Police)',
            static::PestControlServices => 'Pest Control Services',
            static::CleaningServices => 'Cleaning Services',
            static::ContractPackingServicesNec => 'Contract Packing Services n.e.c.',
            static::BusinessServicesNec => 'Business Services n.e.c.',
            static::CentralGovernmentAdministration => 'Central Government Administration',
            static::StateGovernmentAdministration => 'State Government Administration',
            static::LocalGovernmentAdministration => 'Local Government Administration',
            static::Justice => 'Justice',
            static::ForeignGovernmentRepresentation => 'Foreign Government Representation',
            static::Defence => 'Defence',
            static::CommunityServicesSchoolsCharitiesNonProfitOrganisations => 'Community services, schools, charities, non-profit organisations',
            static::PreschoolEducation => 'Preschool Education',
            static::PrimaryEducation => 'Primary Education',
            static::SecondaryEducation => 'Secondary Education',
            static::CombinedPrimarySecondaryEducation => 'Combined Primary & Secondary Education',
            static::SpecialSchoolEducation => 'Special School Education',
            static::HigherEducation => 'Higher Education',
            static::TechnicalFurtherEducation => 'Technical & Further Education',
            static::OtherEducation => 'Other Education',
            static::HealthServicesDoctorsDentistsVeterinarians => 'Health services, doctors, dentists, veterinarians',
            static::HospitalsExceptPsychiatricHospitals => 'Hospitals (except Psychiatric Hospitals)',
            static::PsychiatricHospitals => 'Psychiatric Hospitals',
            static::NursingHomes => 'Nursing Homes',
            static::GeneralPracticeMedicalServices => 'General Practice Medical Services',
            static::SpecialistMedicalServices => 'Specialist Medical Services',
            static::DentalServices => 'Dental Services',
            static::PathologyServices => 'Pathology Services',
            static::OptometryOpticalDispensing => 'Optometry & Optical Dispensing',
            static::AmbulanceServices => 'Ambulance Services',
            static::CommunityHealthCentres => 'Community Health Centres',
            static::PhysiotherapyServices => 'Physiotherapy Services',
            static::ChiropracticServices => 'Chiropractic Services',
            static::HealthServicesNec => 'Health Services n.e.c.',
            static::VeterinaryServices => 'Veterinary Services',
            static::ChildCareServices => 'Child Care Services',
            static::AccommodationForTheAged => 'Accommodation for the Aged',
            static::ResidentialCareServicesNec => 'Residential Care Services n.e.c.',
            static::NonResidentialCareServicesNec => 'Non-Residential Care Services n.e.c.',
            static::RecreationalHospitalityEntertainment => 'Recreational, hospitality, entertainment',
            static::FilmVideoProduction => 'Film & Video Production',
            static::FilmVideoDistribution => 'Film & Video Distribution',
            static::MotionPictureExhibition => 'Motion Picture Exhibition',
            static::RadioServices => 'Radio Services',
            static::TelevisionServices => 'Television Services',
            static::Libraries => 'Libraries',
            static::Museums => 'Museums',
            static::ZoologicalBotanicGardens => 'Zoological & Botanic Gardens',
            static::RecreationalParksGardens => 'Recreational Parks & Gardens',
            static::MusicTheatreProduction => 'Music & Theatre Production',
            static::CreativeArts => 'Creative Arts',
            static::SoundRecordingStudios => 'Sound Recording Studios',
            static::PerformingArtsVenues => 'Performing Arts Venues',
            static::ServicesToTheArtsNec => 'Services to the Arts n.e.c.',
            static::HorseDogRacing => 'Horse & Dog Racing',
            static::SportsGroundsFacilitiesNec => 'Sports Grounds & Facilities n.e.c.',
            static::SportsServicesToSportsNec => 'Sports & Services to Sports n.e.c.',
            static::Lotteries => 'Lotteries',
            static::Casinos => 'Casinos',
            static::GamblingServicesNec => 'Gambling Services n.e.c.',
            static::OtherRecreationServices => 'Other Recreation Services',
            static::VideoHireOutlets => 'Video Hire Outlets',
            static::PersonalHouseholdGoodsHiringNec => 'Personal & Household Goods Hiring n.e.c.',
            static::LaundriesDryCleaners => 'Laundries & Dry Cleaners',
            static::PhotographicFilmProcessing => 'Photographic Film Processing',
            static::PhotographicStudios => 'Photographic Studios',
            static::FuneralDirectorsCrematoriaCemeteries => 'Funeral Directors, Crematoria & Cemeteries',
            static::GardeningServices => 'Gardening Services',
            static::HairdressingBeautySalons => 'Hairdressing & Beauty Salons',
            static::PersonalServicesNec => 'Personal Services n.e.c.',
            static::ReligiousOrganisations => 'Religious Organisations',
            static::BusinessProfessionalAssociations => 'Business & Professional Associations',
            static::LabourAssociations => 'Labour Associations',
            static::InterestGroupsNec => 'Interest Groups n.e.c.',
            static::PoliceServices => 'Police Services',
            static::CorrectiveCentres => 'Corrective Centres',
            static::FireBrigadeServices => 'Fire Brigade Services',
            static::WasteDisposalServices => 'Waste Disposal Services',
            static::PrivateHouseholdsEmployingStaff => 'Private Households Employing Staff',
            default => $this->value
        };
    }
}
