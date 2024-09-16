<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AnzsicDescription: string
{
    use TriesFromNull;

    case NurseryProductionUnderCover = '0111 - Nursery production (under cover)';

    case NurseryProductionOutdoors = '0112 - Nursery production (outdoors)';

    case TurfGrowing = '0113 - Turf growing';

    case FloricultureProductionUnderCover = '0114 - Floriculture production (under cover)';

    case FloricultureProductionOutdoors = '0115 - Floriculture production (outdoors)';

    case MushroomGrowing = '0121 - Mushroom growing';

    case VegetableGrowingUnderCover = '0122 - Vegetable growing (under cover)';

    case VegetableGrowingOutdoors = '0123 - Vegetable growing (outdoors)';

    case GrapeGrowing = '0131 - Grape growing';

    case KiwifruitGrowing = '0132 - Kiwifruit growing';

    case BerryFruitGrowing = '0133 - Berry fruit growing';

    case AppleAndPearGrowing = '0134 - Apple and pear growing';

    case StoneFruitGrowing = '0135 - Stone fruit growing';

    case CitrusFruitGrowing = '0136 - Citrus fruit growing';

    case OliveGrowing = '0137 - Olive growing';

    case OtherFruitAndTreeNutGrowing = '0139 - Other fruit and tree nut growing';

    case SheepFarmingSpecialised = '0141 - Sheep farming (specialised)';

    case BeefCattleFarmingSpecialised = '0142 - Beef cattle farming (specialised)';

    case BeefCattleFeedlotsSpecialised = '0143 - Beef cattle feedlots (specialised)';

    case SheepBeefCattleFarming = '0144 - Sheep-beef cattle farming';

    case GrainSheepOrGrainBeefCattleFarming = '0145 - Grain-sheep or grain-beef cattle farming';

    case RiceGrowing = '0146 - Rice growing';

    case OtherGrainGrowing = '0149 - Other grain growing';

    case SugarCaneGrowing = '0151 - Sugar cane growing';

    case CottonGrowing = '0152 - Cotton growing';

    case OtherCropGrowingNec = '0159 - Other crop growing nec';

    case DairyCattleFarming = '0160 - Dairy cattle farming';

    case PoultryFarmingMeat = '0171 - Poultry farming (meat)';

    case PoultryFarmingEggs = '0172 - Poultry farming (eggs)';

    case DeerFarming = '0180 - Deer farming';

    case HorseFarming = '0191 - Horse farming';

    case PigFarming = '0192 - Pig farming';

    case Beekeeping = '0193 - Beekeeping';

    case OtherLivestockFarmingNec = '0199 - Other livestock farming nec';

    case OffshoreLonglineAndRackAquaculture = '0201 - Offshore longline and rack aquaculture';

    case OffshoreCagedAquaculture = '0202 - Offshore caged aquaculture';

    case OnshoreAquaculture = '0203 - Onshore aquaculture';

    case Forestry = '0301 - Forestry';

    case Logging = '0302 - Logging';

    case RockLobsterAndCrabPotting = '0411 - Rock lobster and crab potting';

    case PrawnFishing = '0412 - Prawn fishing';

    case LineFishing = '0413 - Line fishing';

    case FishTrawlingSeiningAndNetting = '0414 - Fish trawling, seining and netting';

    case OtherFishing = '0419 - Other fishing';

    case HuntingAndTrapping = '0420 - Hunting and trapping';

    case ForestrySupportServices = '0510 - Forestry support services';

    case CottonGinning = '0521 - Cotton ginning';

    case ShearingServices = '0522 - Shearing services';

    case OtherAgricultureAndFishingSupportServices = '0529 - Other agriculture and fishing support services';

    case CoalMining = '0600 - Coal mining';

    case OilAndGasExtraction = '0700 - Oil and gas extraction';

    case IronOreMining = '0801 - Iron ore mining';

    case BauxiteMining = '0802 - Bauxite mining';

    case CopperOreMining = '0803 - Copper ore mining';

    case GoldOreMining = '0804 - Gold ore mining';

    case MineralSandMining = '0805 - Mineral sand mining';

    case NickelOreMining = '0806 - Nickel ore mining';

    case SilverLeadZincOreMining = '0807 - Silver-lead-zinc ore mining';

    case OtherMetalOreMining = '0809 - Other metal ore mining';

    case GravelAndSandQuarrying = '0911 - Gravel and sand quarrying';

    case OtherConstructionMaterialMining = '0919 - Other construction material mining';

    case OtherNonMetallicMineralMiningAndQuarrying = '0990 - Other non-metallic mineral mining and quarrying';

    case PetroleumExploration = '1011 - Petroleum exploration';

    case MineralExploration = '1012 - Mineral exploration';

    case OtherMiningSupportServices = '1090 - Other mining support services';

    case MeatProcessing = '1111 - Meat processing';

    case PoultryProcessing = '1112 - Poultry processing';

    case CuredMeatAndSmallgoodsMfg = '1113 - Cured meat and smallgoods mfg';

    case SeafoodProcessing = '1120 - Seafood processing';

    case MilkAndCreamProcessing = '1131 - Milk and cream processing';

    case IceCreamMfg = '1132 - Ice cream mfg';

    case CheeseAndOtherDairyProductMfg = '1133 - Cheese and other dairy product mfg';

    case FruitAndVegetableProcessing = '1140 - Fruit and vegetable processing';

    case OilAndFatMfg = '1150 - Oil and fat mfg';

    case GrainMillProductMfg = '1161 - Grain mill product mfg';

    case CerealPastaAndBakingMixMfg = '1162 - Cereal, pasta and baking mix mfg';

    case BreadMfgFactoryBased = '1171 - Bread mfg (factory based)';

    case CakeAndPastryMfgFactoryBased = '1172 - Cake and pastry mfg (factory based)';

    case BiscuitMfgFactoryBased = '1173 - Biscuit mfg (factory based)';

    case BakeryProductMfgNonFactoryBased = '1174 - Bakery product mfg (non-factory based)';

    case SugarMfg = '1181 - Sugar mfg';

    case ConfectionaryMfg = '1182 - Confectionary mfg';

    case PotatoCornAndOtherCrispMfg = '1191 - Potato, corn and other crisp mfg';

    case PreparedAnimalAndBirdFeedManufacturing = '1192 - Prepared animal and bird feed manufacturing';

    case OtherFoodProductManufacturingNec = '1199 - Other food product manufacturing nec';

    case SoftDrinkCordialAndSyrupMfg = '1211 - Soft drink, cordial and syrup mfg';

    case BeerMfg = '1212 - Beer mfg';

    case SpiritMfg = '1213 - Spirit mfg';

    case WineAndOtherAlcoholicBeverageMfg = '1214 - Wine and other alcoholic beverage mfg';

    case CigaretteAndTobaccoProductMfg = '1220 - Cigarette and tobacco product mfg';

    case WoolScouring = '1311 - Wool scouring';

    case NaturalTextileMfg = '1312 - Natural textile mfg';

    case SyntheticTextileMfg = '1313 - Synthetic textile mfg';

    case LeatherTanningFurDressingAndLeatherProductMfg = '1320 - Leather tanning, fur dressing and leather product mfg';

    case TextileFloorCoveringMfg = '1331 - Textile floor covering mfg';

    case RopeCordageAndTwineMfg = '1332 - Rope, cordage and twine mfg';

    case CutAndSewnTextileProductMfg = '1333 - Cut and sewn textile product mfg';

    case TextileFinishingAndOtherTextileProductMfg = '1334 - Textile finishing and other textile product mfg';

    case KnittedProductMfg = '1340 - Knitted product mfg';

    case ClothingMfg = '1351 - Clothing mfg';

    case FootwearMfg = '1352 - Footwear mfg';

    case LogSawmilling = '1411 - Log sawmilling';

    case WoodChipping = '1412 - Wood chipping';

    case TimberResawingAndDressing = '1413 - Timber resawing and dressing';

    case PrefabricatedWoodenBuildingMfg = '1491 - Prefabricated wooden building mfg';

    case WoodenStructuralFittingAndComponentMfg = '1492 - Wooden structural fitting and component mfg';

    case VeneerAndPlywoodMfg = '1493 - Veneer and plywood mfg';

    case ReconstitutedWoodProductMfg = '1494 - Reconstituted wood product mfg';

    case OtherWoodProductMfgNec = '1499 - Other wood product mfg nec';

    case PulpPaperAndPaperboardMfg = '1510 - Pulp, paper and paperboard mfg';

    case CorrugatedPaperboardAndPaperboardContainerMfg = '1521 - Corrugated paperboard and paperboard container mfg';

    case PaperBagMfg = '1522 - Paper bag mfg';

    case PaperStationeryMfg = '1523 - Paper stationery mfg';

    case SanitaryPaperProductMfg = '1524 - Sanitary paper product mfg';

    case OtherConvertedPaperProductMfg = '1529 - Other converted paper product mfg';

    case Printing = '1611 - Printing';

    case PrintingSupportServices = '1612 - Printing support services';

    case ReproductionOfRecordedMedia = '1620 - Reproduction of recorded media';

    case PetroleumRefiningAndPetroleumFuelMfg = '1701 - Petroleum refining and petroleum fuel mfg';

    case OtherPetroleumAndCoalProductMfg = '1709 - Other petroleum and coal product mfg';

    case IndustrialGasMfg = '1811 - Industrial gas mfg';

    case BasicOrganicChemicalMfg = '1812 - Basic organic chemical mfg';

    case BasicInorganicChemicalMfg = '1813 - Basic inorganic chemical mfg';

    case SyntheticResinAndSyntheticRubberMfg = '1821 - Synthetic resin and synthetic rubber mfg';

    case OtherBasicPolymerMfg = '1829 - Other basic polymer mfg';

    case FertiliserMfg = '1831 - Fertiliser mfg';

    case PesticideMfg = '1832 - Pesticide mfg';

    case HumanPharmaceuticalAndMedicinalProductMfg = '1841 - Human pharmaceutical and medicinal product mfg';

    case VeterinaryPharmaceuticalAndMedicinalProductMfg = '1842 - Veterinary pharmaceutical and medicinal product mfg';

    case CleaningCompoundMfg = '1851 - Cleaning compound mfg';

    case CosmeticAndToiletryPreparationMfg = '1852 - Cosmetic and toiletry preparation mfg';

    case PhotographicChemicalProductMfg = '1891 - Photographic chemical product mfg';

    case ExplosiveMfg = '1892 - Explosive mfg';

    case OtherBasicChemicalProductMfgNec = '1899 - other basic chemical product mfg nec';

    case PolymerFilmAndSheetPackagingMaterialMfg = '1911 - Polymer film and sheet packaging material mfg';

    case RigidAndSemiRigidPolymerProductMfg = '1912 - Rigid and semi-rigid polymer product mfg';

    case PolymerFoamProductMfg = '1913 - Polymer foam product mfg';

    case TyreMfg = '1914 - Tyre mfg';

    case AdhesiveMfg = '1915 - Adhesive mfg';

    case PaintAndCoatingsMfg = '1916 - Paint and coatings mfg';

    case OtherPolymerProductMfg = '1919 - Other polymer product mfg';

    case NaturalRubberProductMfg = '1920 - Natural rubber product mfg';

    case GlassAndGlassProductMfg = '2010 - Glass and glass product mfg';

    case ClayBrickMfg = '2021 - Clay brick mfg';

    case OtherCeramicProductMfg = '2029 - Other ceramic product mfg';

    case CementAndLimeMfg = '2031 - Cement and lime mfg';

    case PlasterProductMfg = '2032 - Plaster product mfg';

    case ReadyMixedConcreteMfg = '2033 - Ready-mixed concrete mfg';

    case ConcreteProductMfg = '2034 - Concrete product mfg';

    case OtherNonMetallicMineralProductMfg = '2090 - Other non-metallic mineral product mfg';

    case IronSmeltingAndSteelMfg = '2110 - Iron smelting and steel mfg';

    case IronAndSteelCasting = '2121 - Iron and steel casting';

    case SteelPipeAndTubeMfg = '2122 - Steel pipe and tube mfg';

    case AluminaProduction = '2131 - Alumina production';

    case AluminiumSmelting = '2132 - Aluminium smelting';

    case CopperSilverLeadAndZincSmeltingAndRefining = '2133 - Copper, silver, lead and zinc smelting and refining';

    case OtherBasicNonFerrousMetalMfg = '2139 - Other basic non-ferrous metal mfg';

    case NonFerrousMetalCasting = '2141 - Non-ferrous metal casting';

    case AluminiumRollingDrawingExtruding = '2142 - Aluminium rolling, drawing, extruding';

    case OtherBasicNonFerrousMetalProductMfg = '2149 - Other basic non-ferrous metal product mfg';

    case IronAndSteelForging = '2210 - Iron and steel forging';

    case StructuralSteelFabricating = '2221 - Structural steel fabricating';

    case PrefabricatedMetalBuildingMfg = '2222 - Prefabricated metal building mfg';

    case ArchitecturalAluminiumProductMfg = '2223 - Architectural aluminium product mfg';

    case MetalRoofAndGutteringMfgExceptAluminium = '2224 - Metal roof and guttering mfg (except aluminium)';

    case OtherStructuralMetalProductMfg = '2229 - Other structural metal product mfg';

    case BoilerTankAndOtherHeavyGaugeMetalContainerMfg = '2231 - Boiler, tank and other heavy gauge metal container mfg';

    case OtherMetalContainerMfg = '2239 - Other metal container mfg';

    case SheetMetalProductMfgExceptMetalStructuralAndContainerProducts = '2240 - Sheet metal product mfg (except metal structural and container products)';

    case SpringAndWireProductMfg = '2291 - Spring and wire product mfg';

    case NutBoltScrewAndRivetMfg = '2292 - Nut, bolt, screw and rivet mfg';

    case MetalCoatingAndFinishing = '2293 - Metal, coating and finishing';

    case OtherFabricatedMetalProductMfgNec = '2299 - Other fabricated metal product mfg nec';

    case MotorVehicleMfg = '2311 - Motor vehicle mfg';

    case MotorVehicleBodyAndTrailerMfg = '2312 - Motor vehicle body and trailer mfg';

    case AutomotiveElectricalComponentMfg = '2313 - Automotive electrical component mfg';

    case OtherMotorVehiclePartsMfg = '2319 - Other motor vehicle parts mfg';

    case ShipbuildingAndRepairServices = '2391 - Shipbuilding and repair services';

    case BoatbuildingAndRepairServices = '2392 - Boatbuilding and repair services';

    case RailwayRollingStockMfgAndRepairServices = '2393 - Railway rolling stock mfg and repair services';

    case AircraftMfgAndRepairServices = '2394 - Aircraft mfg and repair services';

    case OtherTransportEquipmentMfgNec = '2399 - Other transport equipment mfg nec';

    case PhotographicOpticalAndOpthalmicEquipmentMfg = '2411 - Photographic, optical and opthalmic equipment mfg';

    case MedicalAndSurgicalEquipmentMfg = '2412 - Medical and surgical equipment mfg';

    case OtherProfessionalAndScientificEquipmentMfg = '2419 - Other professional and scientific equipment mfg';

    case ComputerAndElectronicOfficeEquipmentMfg = '2421 - Computer and electronic office equipment mfg';

    case CommunicationEquipmentMfg = '2422 - Communication equipment mfg';

    case OtherElectronicEquipmentMfg = '2429 - Other electronic equipment mfg';

    case ElectricCableAndWireMfg = '2431 - Electric cable and wire mfg';

    case ElectricLightingEquipmentMfg = '2432 - Electric lighting equipment mfg';

    case OtherElectricalEquipmentMfg = '2439 - Other electrical equipment mfg';

    case WhitewareApplianceMfg = '2441 - Whiteware appliance mfg';

    case OtherDomesticApplianceMfg = '2449 - Other domestic appliance mfg';

    case PumpAndCompressorMfg = '2451 - Pump and compressor mfg';

    case FixedSpaceHeatingCoolingVentilationEquipmentMfg = '2452 - Fixed space heating, cooling, ventilation equipment mfg';

    case AgriculturalMachineryAndEquipmentMfg = '2461 - Agricultural machinery and equipment mfg';

    case MiningAndConstructionMachineryMfg = '2462 - Mining and construction machinery mfg';

    case MachineToolAndPartsMfg = '2463 - Machine tool and parts mfg';

    case OtherSpecialisedMachineryAndEquipmentMfg = '2469 - Other specialised machinery and equipment mfg';

    case LiftingAndMaterialHandlingEquipmentMfg = '2491 - Lifting and material handling equipment mfg';

    case OtherMachineryAndEquipmentMfgNec = '2499 - Other machinery and equipment mfg nec';

    case WoodenFurnitureAndUpholsteredSeatMfg = '2511 - Wooden furniture and upholstered seat mfg';

    case MetalFurnitureMfg = '2512 - Metal furniture mfg';

    case MattressMfg = '2513 - Mattress mfg';

    case OtherFurnitureMfg = '2519 - Other furniture mfg';

    case JewelleryAndSilverwareMfg = '2591 - Jewellery and silverware mfg';

    case ToySportingAndRecreationalProductMfg = '2592 - Toy, sporting and recreational product mfg';

    case OtherMfgNec = '2599 - Other mfg nec';

    case FossilFuelElectricityGeneration = '2611 - Fossil fuel electricity generation';

    case HydroElectricityGeneration = '2612 - Hydro-electricity generation';

    case OtherElectricityGeneration = '2619 - Other electricity generation';

    case ElectricityTransmission = '2620 - Electricity transmission';

    case ElectricityDistribution = '2630 - Electricity distribution';

    case OnSellingElectricityAndElectricityMarketOperation = '2640 - On-selling electricity and electricity market operation';

    case GasSupply = '2700 - Gas supply';

    case WaterSupply = '2811 - Water supply';

    case SewerageAndDrainageServices = '2812 - Sewerage and drainage services';

    case SolidWasteCollectionServices = '2911 - Solid waste collection services';

    case OtherWasteCollectionServices = '2919 - Other waste collection services';

    case WasteTreatmentAndDisposalServices = '2921 - Waste treatment and disposal services';

    case WasteRemediationAndMaterialsRecoveryServices = '2922 - Waste remediation and materials recovery services';

    case HouseConstruction = '3011 - House construction';

    case OtherResidentialBuildingConstruction = '3019 - Other residential building construction';

    case NonResidentialBuildingConstruction = '3020 - Non-residential building construction';

    case RoadAndBridgeConstruction = '3101 - Road and bridge construction';

    case OtherHeavyAndCivilEngineeringConstruction = '3109 - Other heavy and civil engineering construction';

    case LandDevelopmentAndSubdivisions = '3211 - Land development and subdivisions';

    case SitePreparationServices = '3212 - Site preparation services';

    case ConcretingServices = '3221 - Concreting services';

    case BricklayingServices = '3222 - Bricklaying services';

    case RoofingServices = '3223 - Roofing services';

    case StructuralSteelErectionServices = '3224 - Structural steel erection services';

    case PlumbingServices = '3231 - Plumbing services';

    case ElectricalServices = '3232 - Electrical services';

    case AirConditioningAndHeatingServices = '3233 - Air conditioning and heating services';

    case FireAndSecurityAlarmInstallationServices = '3234 - Fire and security alarm installation services';

    case OtherBuildingInstallationServices = '3239 - Other building installation services';

    case PlasteringAndCeilingServices = '3241 - Plastering and ceiling services';

    case CarpentryServices = '3242 - Carpentry services';

    case TilingAndCarpetingServices = '3243 - Tiling and carpeting services';

    case PaintingAndDecoratingServices = '3244 - Painting and decorating services';

    case GlazingServices = '3245 - Glazing services';

    case LandscapeConstructionServices = '3291 - Landscape construction services';

    case HireOfConstructionMachineryWithOperator = '3292 - Hire of construction machinery with operator';

    case OtherConstructionServicesNec = '3299 - Other construction services nec';

    case WoolWholesaling = '3311 - Wool wholesaling';

    case CerealGrainWholesaling = '3312 - Cereal grain wholesaling';

    case OtherAgriculturalProductWholesaling = '3319 - Other agricultural product wholesaling';

    case PetroleumProductWholesaling = '3321 - Petroleum product wholesaling';

    case MetalAndMineralWholesaling = '3322 - Metal and mineral wholesaling';

    case IndustrialAndAgriculturalChemicalProductWholesaling = '3323 - Industrial and agricultural chemical product wholesaling';

    case TimberWholesaling = '3331 - Timber wholesaling';

    case PlumbingGoodsWholesaling = '3332 - Plumbing goods wholesaling';

    case OtherHardwareGoodsWholesaling = '3339 - Other hardware goods wholesaling';

    case AgriculturalAndConstructionMachineryWholesaling = '3411 - Agricultural and construction machinery wholesaling';

    case OtherSpecialisedIndustrialMachineryAndEquipmentWholesaling = '3419 - Other specialised industrial machinery and equipment wholesaling';

    case ProfessionalAndScientificGoodsWholesaling = '3491 - Professional and scientific goods wholesaling';

    case ComputerAndComputerPeripheralWholesaling = '3492 - Computer and computer peripheral wholesaling';

    case TelecommunicationGoodsWholesaling = '3493 - Telecommunication goods wholesaling';

    case OtherElectricalAndElectronicGoodsWholesaling = '3494 - Other electrical and electronic goods wholesaling';

    case OtherMachineryAndEquipmentWholesalingNec = '3499 - Other machinery and equipment wholesaling nec';

    case CarWholesaling = '3501 - Car wholesaling';

    case CommercialVehicleWholesaling = '3502 - Commercial vehicle wholesaling';

    case TrailerAndOtherMotorVehicleWholesaling = '3503 - Trailer and other motor vehicle wholesaling';

    case MotorVehicleNewPartsWholesaling = '3504 - Motor vehicle new parts wholesaling';

    case MotorVehicleDismantlingAndUsedPartsWholesaling = '3505 - Motor vehicle dismantling and used parts wholesaling';

    case GeneralLineGroceryWholesaling = '3601 - General line grocery wholesaling';

    case MeatPoultryAndSmallgoodsWholesaling = '3602 - Meat, poultry and smallgoods wholesaling';

    case DairyProduceWholesaling = '3603 - Dairy produce wholesaling';

    case FishAndSeafoodWholesaling = '3604 - Fish and seafood wholesaling';

    case FruitAndVegetableWholesaling = '3605 - Fruit and vegetable wholesaling';

    case LiquorAndTobaccoProductWholesaling = '3606 - Liquor and tobacco product wholesaling';

    case OtherGroceryWholesaling = '3609 - Other grocery wholesaling';

    case TextileProductWholesaling = '3711 - Textile product wholesaling';

    case ClothingAndFootwearWholesaling = '3712 - Clothing and footwear wholesaling';

    case PharmaceuticalAndToiletryGoodsWholesaling = '3720 - Pharmaceutical and toiletry goods wholesaling';

    case FurnitureAndFloorCoveringsWholesaling = '3731 - Furniture and floor coverings wholesaling';

    case JewelleryAndWatchWholesaling = '3732 - Jewellery and watch wholesaling';

    case KitchenAndDiningwareWholesaling = '3733 - Kitchen and diningware wholesaling';

    case ToyAndSportingGoodsWholesaling = '3734 - Toy and sporting goods wholesaling';

    case BookAndMagazineWholesaling = '3735 - Book and magazine wholesaling';

    case PaperProductWholesaling = '3736 - Paper product wholesaling';

    case OtherGoodsWholesalingNec = '3739 - Other goods wholesaling nec';

    case CommissionBasedWholesaling = '3800 - Commission-based wholesaling';

    case CarRetailing = '3911 - Car retailing';

    case MotorCycleRetailing = '3912 - Motor cycle retailing';

    case TrailerAndOtherMotorVehicleRetailing = '3913 - Trailer and other motor vehicle retailing';

    case MotorVehiclePartsRetailing = '3921 - Motor vehicle parts retailing';

    case TyreRetailing = '3922 - Tyre retailing';

    case FuelRetailing = '4000 - Fuel retailing';

    case SupermarketAndGroceryStores = '4110 - Supermarket and grocery stores';

    case FreshMeatFishAndPoultryRetailing = '4121 - Fresh meat, fish and poultry retailing';

    case FruitAndVegetableRetailing = '4122 - Fruit and vegetable retailing';

    case LiquorRetailing = '4123 - Liquor retailing';

    case OtherSpecialisedFoodRetailing = '4129 - Other specialised food retailing';

    case FurnitureRetailing = '4211 - Furniture retailing';

    case FloorCoveringsRetailing = '4212 - Floor coverings retailing';

    case HousewareRetailing = '4213 - Houseware retailing';

    case ManchesterAndOtherTextileGoodsRetailing = '4214 - Manchester and other textile goods retailing';

    case ElectricalElectronicAndGasApplianceRetailing = '4221 - Electrical, electronic and gas appliance retailing';

    case ComputerAndComputerPeripheralRetailing = '4222 - Computer and computer peripheral retailing';

    case OtherElectricalAndElectronicGoodsRetailing = '4229 - Other electrical and electronic goods retailing';

    case HardwareAndBuildingSuppliesRetailing = '4231 - Hardware and building supplies retailing';

    case GardenSuppliesRetailing = '4232 - Garden supplies retailing';

    case SportAndCampingEquipmentRetailing = '4241 - Sport and camping equipment retailing';

    case EntertainmentMediaRetailing = '4242 - Entertainment media retailing';

    case ToyAndGameRetailing = '4243 - Toy and game retailing';

    case NewspaperAndBookRetailing = '4244 - Newspaper and book retailing';

    case MarineEquipmentRetailing = '4245 - Marine equipment retailing';

    case ClothingRetailing = '4251 - Clothing retailing';

    case FootwearRetailing = '4252 - Footwear retailing';

    case WatchAndJewelleryRetailing = '4253 - Watch and jewellery retailing';

    case OtherPersonalAccessoryRetailing = '4259 - Other personal accessory retailing';

    case DepartmentStores = '4260 - Department stores';

    case PharmaceuticalCosmeticAndToiletryGoodsRetailing = '4271 - Pharmaceutical, cosmetic and toiletry goods retailing';

    case StationeryGoodsRetailing = '4272 - Stationery goods retailing';

    case AntiqueAndUsedGoodsRetailing = '4273 - Antique and used goods retailing';

    case FlowerRetailing = '4274 - Flower retailing';

    case OtherStoreBasedRetailingNec = '4279 - Other store-based retailing nec';

    case NonStoreRetailing = '4310 - Non-store retailing';

    case RetailCommissionBasedBuyingAndOrSelling = '4320 - Retail commission-based buying and/or selling';

    case Accommodation = '4400 - Accommodation';

    case CafesAndRestaurants = '4511 - Cafes and restaurants';

    case TakeawayFoodServices = '4512 - Takeaway food services';

    case CateringServices = '4513 - Catering services';

    case PubsTavernAndBars = '4520 - Pubs, tavern and bars';

    case ClubsHospitality = '4530 - Clubs (Hospitality)';

    case RoadFreightTransport = '4610 - Road freight transport';

    case InterurbanAndRuralBusTransport = '4621 - Interurban and rural bus transport';

    case UrbanBusTransportIncludingTramway = '4622 - Urban bus transport (including tramway)';

    case TaxiAndOtherRoadTransport = '4623 - Taxi and other road transport';

    case RailFreightTransport = '4710 - Rail freight transport';

    case RailPassengerTransport = '4720 - Rail passenger transport';

    case WaterFreightTransport = '4810 - Water freight transport';

    case WaterPassengerTransport = '4820 - Water passenger transport';

    case AirAndSpaceTransport = '4900 - Air and space transport';

    case ScenicAndSightseeingTransport = '5010 - Scenic and sightseeing transport';

    case PipelineTransport = '5021 - Pipeline transport';

    case OtherTransportNec = '5029 - Other transport nec';

    case PostalServices = '5101 - Postal services';

    case CourierPickUpAndDeliveryServices = '5102 - Courier pick-up and delivery services';

    case StevedoringServices = '5211 - Stevedoring services';

    case PortAndWaterTransportTerminalOperations = '5212 - Port and water transport terminal operations';

    case OtherWaterTransportSupportServices = '5219 - Other water transport support services';

    case AirportOperationsAndOtherAirTransportSupportServices = '5220 - Airport operations and other air transport support services';

    case CustomsAgencyServices = '5291 - Customs agency services';

    case FreightForwardingServices = '5292 - Freight forwarding services';

    case OtherTransportSupportServicesNec = '5299 - Other transport support services nec';

    case GrainStorageServices = '5301 - Grain storage services';

    case OtherWarehousingAndStorageServices = '5309 - Other warehousing and storage services';

    case NewspaperPublishing = '5411 - Newspaper publishing';

    case MagazineAndOtherPeriodicalPublishing = '5412 - Magazine and other periodical publishing';

    case BookPublishing = '5413 - Book publishing';

    case DirectoryAndMailingListPublishing = '5414 - Directory and mailing list publishing';

    case OtherPublishingExceptSoftwareMusicAndInternet = '5419 - Other publishing (except software, music and internet)';

    case SoftwarePublishing = '5420 - Software publishing';

    case MotionPictureAndVideoProduction = '5511 - Motion picture and video production';

    case MotionPictureAndVideoDistribution = '5512 - Motion picture and video distribution';

    case MotionPictureExhibition = '5513 - Motion picture exhibition';

    case PostProductionServicesAndOtherMotionPictureAndVideoActivities = '5514 - Post-production services and other motion picture and video activities';

    case MusicPublishing = '5521 - Music publishing';

    case MusicAndOtherSoundRecordingActivities = '5522 - Music and other sound recording activities';

    case RadioBroadcasting = '5610 - Radio broadcasting';

    case FreeToAirTelevisionBroadcasting = '5621 - Free-to-air television broadcasting';

    case CableAndOtherSubscriptionBroadcasting = '5622 - Cable and other subscription broadcasting';

    case InternetPublishingAndBroadcasting = '5700 - Internet publishing and broadcasting';

    case WiredTelecommunicationsNetworkOperations = '5801 - Wired telecommunications network operations';

    case OtherTelecommunicationsNetworkOperations = '5802 - Other telecommunications network operations';

    case OtherTelecommunicationsServices = '5809 - Other telecommunications services';

    case InternetServiceProvidersAndWebSearchPortals = '5910 - Internet service providers and web search portals';

    case DataProcessingAndWebHostingServices = '5921 - Data processing and web hosting services';

    case ElectronicInformationStorageServices = '5922 - Electronic information storage services';

    case LibrariesAndArchives = '6010 - Libraries and archives';

    case OtherInformationServices = '6020 - Other information services';

    case CentralBanking = '6210 - Central banking';

    case Banking = '6221 - Banking';

    case BuildingSocietyOperation = '6222 - Building society operation';

    case CreditUnionOperation = '6223 - Credit union operation';

    case OtherDepositoryFinancialIntermediation = '6229 - Other depository financial intermediation';

    case NonDepositoryFinancing = '6230 - Non-depository financing';

    case FinancialAssetInvesting = '6240 - Financial asset investing';

    case LifeInsurance = '6310 - Life insurance';

    case HealthInsurance = '6321 - Health insurance';

    case GeneralInsurance = '6322 - General insurance';

    case SuperannuationFunds = '6330 - Superannuation funds';

    case FinancialAssetBrokingServices = '6411 - Financial asset broking services';

    case OtherAuxiliaryFinanceAndInvestmentServices = '6419 - Other auxiliary finance and investment services';

    case AuxiliaryInsuranceServices = '6420 - Auxiliary insurance services';

    case PassengerCarRentalAndHiring = '6611 - Passenger car rental and hiring';

    case OtherMotorVehicleAndTransportEquipmentRentalAndHiring = '6619 - Other motor vehicle and transport equipment rental and hiring';

    case FarmAnimalsAndBloodstockLeasing = '6620 - Farm animals and bloodstock leasing';

    case HeavyMachineryAndScaffoldingRentalAndHiring = '6631 - Heavy machinery and scaffolding rental and hiring';

    case VideoAndOtherElectronicMediaRentalAndHiring = '6632 - Video and other electronic media rental and hiring';

    case OtherGoodsAndEquipmentRentalAndHiringNec = '6639 - Other goods and equipment rental and hiring nec';

    case NonFinancialIntangibleAssetsExceptCopyrightsLeasing = '6640 - Non-financial intangible assets (except copyrights) leasing';

    case ResidentialPropertyOperators = '6711 - Residential property operators';

    case NonResidentialPropertyOperators = '6712 - Non-residential property operators';

    case RealEstateServices = '6720 - Real estate services';

    case ScientificResearchServices = '6910 - Scientific research services';

    case ArchitecturalServices = '6921 - Architectural services';

    case SurveyingAndMappingServices = '6922 - Surveying and mapping services';

    case EngineeringDesignAndEngineeringConsultingServices = '6923 - Engineering design and engineering consulting services';

    case OtherSpecialisedDesignServices = '6924 - Other specialised design services';

    case ScientificTestingAndAnalysisServices = '6925 - Scientific testing and analysis services';

    case LegalServices = '6931 - Legal services';

    case AccountingServices = '6932 - Accounting services';

    case AdvertisingServices = '6940 - Advertising services';

    case MarketResearchAndStatisticalServices = '6950 - Market research and statistical services';

    case CorporateHeadOfficeManagementServices = '6961 - Corporate head office management services';

    case ManagementAdviceAndRelatedConsultingServices = '6962 - Management advice and related consulting services';

    case VeterinaryServices = '6970 - Veterinary services';

    case ProfessionalPhotographicServices = '6991 - Professional photographic services';

    case OtherProfessionalScientificAndTechnicalServicesNec = '6999 - Other professional, scientific and technical services nec';

    case ComputerSystemDesignAndRelatedServices = '7000 - Computer system design and related services';

    case EmploymentPlacementAndRecruitmentServices = '7211 - Employment placement and recruitment services';

    case LabourSupplyServices = '7212 - Labour supply services';

    case TravelAgencyServiceAndTourArrangementServices = '7220 - Travel agency service and tour arrangement services';

    case OfficeAdministrativeServices = '7291 - Office administrative services';

    case DocumentPreparationServices = '7292 - Document preparation services';

    case CreditReportingAndDebtCollectionServices = '7293 - Credit reporting and debt collection services';

    case CallCentreOperation = '7294 - Call centre operation';

    case OtherAdministrativeServicesNec = '7299 - Other administrative services nec';

    case BuildingAndOtherIndustrialCleaningServices = '7311 - Building and other industrial cleaning services';

    case BuildingPestControlServices = '7312 - Building pest control services';

    case GardeningServices = '7313 - Gardening services';

    case PackagingServices = '7320 - Packaging services';

    case CentralGovernmentAdministration = '7510 - Central government administration';

    case StateGovernmentAdministration = '7520 - State government administration';

    case LocalGovernmentAdministration = '7530 - Local government administration';

    case Justice = '7504 - Justice';

    case DomesticGovernmentRepresentation = '7551 - Domestic government representation';

    case ForeignGovernmentRepresentation = '7552 - Foreign government representation';

    case Defence = '7600 - Defence';

    case PoliceServices = '7711 - Police services';

    case InvestigationAndSecurityServices = '7712 - Investigation and security services';

    case FireProtectionAndOtherEmergencyServices = '7713 - Fire protection and other emergency services';

    case CorrectionalAndDetentionServices = '7714 - Correctional and detention services';

    case OtherPublicOrderAndSafetyServices = '7719 - Other public order and safety services';

    case RegulatoryServices = '7720 - Regulatory services';

    case PreschoolEducation = '8010 - Preschool education';

    case PrimaryEducation = '8021 - Primary education';

    case SecondaryEducation = '8022 - Secondary education';

    case CombinedPrimaryAndSecondaryEducation = '8023 - Combined primary and secondary education';

    case SpecialSchoolEducation = '8024 - Special school education';

    case TechnicalAndVocationalEducationAndTraining = '8101 - Technical and vocational education and training';

    case HigherEducation = '8102 - Higher education';

    case SportsAndPhysicalRecreationInstruction = '8211 - Sports and physical recreation instruction';

    case ArtsEducation = '8212 - Arts education';

    case AdultCommunityAndOtherEducationNec = '8219 - Adult, community and other education nec';

    case EducationalSupportServices = '8220 - Educational support services';

    case HospitalsExceptPsychiatricHospitals = '8401 - Hospitals (except psychiatric hospitals)';

    case PsychiatricHospitals = '8402 - Psychiatric hospitals';

    case GeneralPracticeMedicalServices = '8511 - General practice medical services';

    case SpecialistMedicalServices = '8512 - Specialist medical services';

    case PathologyAndDiagnosticImagingServices = '8520 - Pathology and diagnostic imaging services';

    case DentalServices = '8531 - Dental services';

    case OptometryAndOpticalDispensing = '8532 - Optometry and optical dispensing';

    case PhysiotherapyServices = '8533 - Physiotherapy services';

    case ChiropracticAndOsteopathicServices = '8534 - Chiropractic and osteopathic services';

    case OtherAlliedHealthServices = '8539 - Other allied health services';

    case AmbulanceServices = '8591 - Ambulance services';

    case OtherHealthCareServicesNec = '8599 - Other health care services nec';

    case AgedCareResidentialServices = '8601 - Aged care residential services';

    case OtherResidentialCareServices = '8609 - Other residential care services';

    case ChildCareServices = '8710 - Child care services';

    case OtherSocialAssistanceServices = '8790 - Other social assistance services';

    case MuseumOperation = '8910 - Museum operation';

    case ZoologicalAndBotanicalGardensOperation = '8921 - Zoological and botanical gardens operation';

    case NatureReservesAndConservationParksOperation = '8922 - Nature reserves and conservation parks operation';

    case PerformingArtsOperation = '9001 - Performing arts operation';

    case CreativeArtistsMusiciansWritersAndPerformers = '9002 - Creative artists, musicians, writers and performers';

    case PerformingArtsVenueOperation = '9003 - Performing arts venue operation';

    case HealthAndFitnessCentresAndGymnasiaOperation = '9111 - Health and fitness centres and gymnasia operation';

    case SportsAndPhysicalRecreationClubsAndSportsProfessionals = '9112 - Sports and physical recreation clubs and sports professionals';

    case SportsAndPhysicalRecreationVenuesGroundsAndFacilitiesOperation = '9113 - Sports and physical recreation venues, grounds and facilities operation';

    case SportsAndPhysicalRecreationAdministrativeService = '9114 - Sports and physical recreation administrative service';

    case HorseAndDogRacingAdministrationAndTrackOperations = '9121 - Horse and dog racing administration and track operations';

    case OtherHorseAndDogRacingActivities = '9129 - Other horse and dog racing activities';

    case AmusementParksAndCentresOperation = '9131 - Amusement parks and centres operation';

    case AmusementAndOtherRecreationalActivitiesNec = '9139 - Amusement and other recreational activities nec';

    case CasinoOperation = '9201 - Casino operation';

    case LotteryOperation = '9202 - Lottery operation';

    case OtherGamblingActivities = '9209 - Other gambling activities';

    case AutomotiveElectricalServices = '9411 - Automotive electrical services';

    case AutomotiveBodyPaintAndInteriorRepair = '9412 - Automotive body, paint and interior repair';

    case OtherAutomotiveRepairAndMaintenance = '9419 - Other automotive repair and maintenance';

    case DomesticApplianceAndRepairAndMaintenance = '9421 - Domestic appliance and repair and maintenance';

    case ElectronicExceptDomesticApplianceAndPrecisionEquipmentRepairAndMaintenance = '9422 - Electronic (except domestic appliance) and precision equipment repair and maintenance';

    case OtherMachineryAndEquipmentRepairMaintenance = '9429 - Other machinery and equipment repair maintenance';

    case ClothingAndFootwearRepair = '9491 - Clothing and footwear repair';

    case OtherRepairAndMaintenanceNec = '9499 - Other repair and maintenance nec';

    case HairdressingAndBeautyServices = '9511 - Hairdressing and beauty services';

    case DietAndWeightReductionCentreOperation = '9512 - Diet and weight reduction centre operation';

    case FuneralCrematoriumAndCemeteryServices = '9520 - Funeral, crematorium and cemetery services';

    case LaundryAndDryCleaningServices = '9531 - Laundry and dry-cleaning services';

    case PhotographicFilmProcessing = '9532 - Photographic film processing';

    case ParkingServices = '9533 - Parking services';

    case BrothelKeepingAndProstitutionServices = '9534 - Brothel keeping and prostitution services';

    case OtherPersonalServicesNec = '9539 - Other personal services nec';

    case ReligiousServices = '9540 - Religious services';

    case BusinessAndProfessionalAssociationServices = '9551 - Business and professional association services';

    case LabourAssociationServices = '9552 - Labour association services';

    case OtherInterestGroupServicesNec = '9559 - Other interest group services nec';

    case PrivateHouseholdsEmployingStaff = '9601 - Private households employing staff';

    case UndifferentiatedGoodsProducingActivitiesOfPrivateHouseholdsForOwnUse = '9602 - Undifferentiated goods-producing activities of private households for own use';

    case UndifferentiatedServiceProducingActivitiesOfPrivateHouseholdsForOwnUse = '9603 - Undifferentiated service-producing activities of private households for own use';

    public function toCode(): AnzsicCode
    {
        return match ($this) {
            self::NurseryProductionUnderCover => AnzsicCode::Code0111,
            self::NurseryProductionOutdoors => AnzsicCode::Code0112,
            self::TurfGrowing => AnzsicCode::Code0113,
            self::FloricultureProductionUnderCover => AnzsicCode::Code0114,
            self::FloricultureProductionOutdoors => AnzsicCode::Code0115,
            self::MushroomGrowing => AnzsicCode::Code0121,
            self::VegetableGrowingUnderCover => AnzsicCode::Code0122,
            self::VegetableGrowingOutdoors => AnzsicCode::Code0123,
            self::GrapeGrowing => AnzsicCode::Code0131,
            self::KiwifruitGrowing => AnzsicCode::Code0132,
            self::BerryFruitGrowing => AnzsicCode::Code0133,
            self::AppleAndPearGrowing => AnzsicCode::Code0134,
            self::StoneFruitGrowing => AnzsicCode::Code0135,
            self::CitrusFruitGrowing => AnzsicCode::Code0136,
            self::OliveGrowing => AnzsicCode::Code0137,
            self::OtherFruitAndTreeNutGrowing => AnzsicCode::Code0139,
            self::SheepFarmingSpecialised => AnzsicCode::Code0141,
            self::BeefCattleFarmingSpecialised => AnzsicCode::Code0142,
            self::BeefCattleFeedlotsSpecialised => AnzsicCode::Code0143,
            self::SheepBeefCattleFarming => AnzsicCode::Code0144,
            self::GrainSheepOrGrainBeefCattleFarming => AnzsicCode::Code0145,
            self::RiceGrowing => AnzsicCode::Code0146,
            self::OtherGrainGrowing => AnzsicCode::Code0149,
            self::SugarCaneGrowing => AnzsicCode::Code0151,
            self::CottonGrowing => AnzsicCode::Code0152,
            self::OtherCropGrowingNec => AnzsicCode::Code0159,
            self::DairyCattleFarming => AnzsicCode::Code0160,
            self::PoultryFarmingMeat => AnzsicCode::Code0171,
            self::PoultryFarmingEggs => AnzsicCode::Code0172,
            self::DeerFarming => AnzsicCode::Code0180,
            self::HorseFarming => AnzsicCode::Code0191,
            self::PigFarming => AnzsicCode::Code0192,
            self::Beekeeping => AnzsicCode::Code0193,
            self::OtherLivestockFarmingNec => AnzsicCode::Code0199,
            self::OffshoreLonglineAndRackAquaculture => AnzsicCode::Code0201,
            self::OffshoreCagedAquaculture => AnzsicCode::Code0202,
            self::OnshoreAquaculture => AnzsicCode::Code0203,
            self::Forestry => AnzsicCode::Code0301,
            self::Logging => AnzsicCode::Code0302,
            self::RockLobsterAndCrabPotting => AnzsicCode::Code0411,
            self::PrawnFishing => AnzsicCode::Code0412,
            self::LineFishing => AnzsicCode::Code0413,
            self::FishTrawlingSeiningAndNetting => AnzsicCode::Code0414,
            self::OtherFishing => AnzsicCode::Code0419,
            self::HuntingAndTrapping => AnzsicCode::Code0420,
            self::ForestrySupportServices => AnzsicCode::Code0510,
            self::CottonGinning => AnzsicCode::Code0521,
            self::ShearingServices => AnzsicCode::Code0522,
            self::OtherAgricultureAndFishingSupportServices => AnzsicCode::Code0529,
            self::CoalMining => AnzsicCode::Code0600,
            self::OilAndGasExtraction => AnzsicCode::Code0700,
            self::IronOreMining => AnzsicCode::Code0801,
            self::BauxiteMining => AnzsicCode::Code0802,
            self::CopperOreMining => AnzsicCode::Code0803,
            self::GoldOreMining => AnzsicCode::Code0804,
            self::MineralSandMining => AnzsicCode::Code0805,
            self::NickelOreMining => AnzsicCode::Code0806,
            self::SilverLeadZincOreMining => AnzsicCode::Code0807,
            self::OtherMetalOreMining => AnzsicCode::Code0809,
            self::GravelAndSandQuarrying => AnzsicCode::Code0911,
            self::OtherConstructionMaterialMining => AnzsicCode::Code0919,
            self::OtherNonMetallicMineralMiningAndQuarrying => AnzsicCode::Code0990,
            self::PetroleumExploration => AnzsicCode::Code1011,
            self::MineralExploration => AnzsicCode::Code1012,
            self::OtherMiningSupportServices => AnzsicCode::Code1090,
            self::MeatProcessing => AnzsicCode::Code1111,
            self::PoultryProcessing => AnzsicCode::Code1112,
            self::CuredMeatAndSmallgoodsMfg => AnzsicCode::Code1113,
            self::SeafoodProcessing => AnzsicCode::Code1120,
            self::MilkAndCreamProcessing => AnzsicCode::Code1131,
            self::IceCreamMfg => AnzsicCode::Code1132,
            self::CheeseAndOtherDairyProductMfg => AnzsicCode::Code1133,
            self::FruitAndVegetableProcessing => AnzsicCode::Code1140,
            self::OilAndFatMfg => AnzsicCode::Code1150,
            self::GrainMillProductMfg => AnzsicCode::Code1161,
            self::CerealPastaAndBakingMixMfg => AnzsicCode::Code1162,
            self::BreadMfgFactoryBased => AnzsicCode::Code1171,
            self::CakeAndPastryMfgFactoryBased => AnzsicCode::Code1172,
            self::BiscuitMfgFactoryBased => AnzsicCode::Code1173,
            self::BakeryProductMfgNonFactoryBased => AnzsicCode::Code1174,
            self::SugarMfg => AnzsicCode::Code1181,
            self::ConfectionaryMfg => AnzsicCode::Code1182,
            self::PotatoCornAndOtherCrispMfg => AnzsicCode::Code1191,
            self::PreparedAnimalAndBirdFeedManufacturing => AnzsicCode::Code1192,
            self::OtherFoodProductManufacturingNec => AnzsicCode::Code1199,
            self::SoftDrinkCordialAndSyrupMfg => AnzsicCode::Code1211,
            self::BeerMfg => AnzsicCode::Code1212,
            self::SpiritMfg => AnzsicCode::Code1213,
            self::WineAndOtherAlcoholicBeverageMfg => AnzsicCode::Code1214,
            self::CigaretteAndTobaccoProductMfg => AnzsicCode::Code1220,
            self::WoolScouring => AnzsicCode::Code1311,
            self::NaturalTextileMfg => AnzsicCode::Code1312,
            self::SyntheticTextileMfg => AnzsicCode::Code1313,
            self::LeatherTanningFurDressingAndLeatherProductMfg => AnzsicCode::Code1320,
            self::TextileFloorCoveringMfg => AnzsicCode::Code1331,
            self::RopeCordageAndTwineMfg => AnzsicCode::Code1332,
            self::CutAndSewnTextileProductMfg => AnzsicCode::Code1333,
            self::TextileFinishingAndOtherTextileProductMfg => AnzsicCode::Code1334,
            self::KnittedProductMfg => AnzsicCode::Code1340,
            self::ClothingMfg => AnzsicCode::Code1351,
            self::FootwearMfg => AnzsicCode::Code1352,
            self::LogSawmilling => AnzsicCode::Code1411,
            self::WoodChipping => AnzsicCode::Code1412,
            self::TimberResawingAndDressing => AnzsicCode::Code1413,
            self::PrefabricatedWoodenBuildingMfg => AnzsicCode::Code1491,
            self::WoodenStructuralFittingAndComponentMfg => AnzsicCode::Code1492,
            self::VeneerAndPlywoodMfg => AnzsicCode::Code1493,
            self::ReconstitutedWoodProductMfg => AnzsicCode::Code1494,
            self::OtherWoodProductMfgNec => AnzsicCode::Code1499,
            self::PulpPaperAndPaperboardMfg => AnzsicCode::Code1510,
            self::CorrugatedPaperboardAndPaperboardContainerMfg => AnzsicCode::Code1521,
            self::PaperBagMfg => AnzsicCode::Code1522,
            self::PaperStationeryMfg => AnzsicCode::Code1523,
            self::SanitaryPaperProductMfg => AnzsicCode::Code1524,
            self::OtherConvertedPaperProductMfg => AnzsicCode::Code1529,
            self::Printing => AnzsicCode::Code1611,
            self::PrintingSupportServices => AnzsicCode::Code1612,
            self::ReproductionOfRecordedMedia => AnzsicCode::Code1620,
            self::PetroleumRefiningAndPetroleumFuelMfg => AnzsicCode::Code1701,
            self::OtherPetroleumAndCoalProductMfg => AnzsicCode::Code1709,
            self::IndustrialGasMfg => AnzsicCode::Code1811,
            self::BasicOrganicChemicalMfg => AnzsicCode::Code1812,
            self::BasicInorganicChemicalMfg => AnzsicCode::Code1813,
            self::SyntheticResinAndSyntheticRubberMfg => AnzsicCode::Code1821,
            self::OtherBasicPolymerMfg => AnzsicCode::Code1829,
            self::FertiliserMfg => AnzsicCode::Code1831,
            self::PesticideMfg => AnzsicCode::Code1832,
            self::HumanPharmaceuticalAndMedicinalProductMfg => AnzsicCode::Code1841,
            self::VeterinaryPharmaceuticalAndMedicinalProductMfg => AnzsicCode::Code1842,
            self::CleaningCompoundMfg => AnzsicCode::Code1851,
            self::CosmeticAndToiletryPreparationMfg => AnzsicCode::Code1852,
            self::PhotographicChemicalProductMfg => AnzsicCode::Code1891,
            self::ExplosiveMfg => AnzsicCode::Code1892,
            self::OtherBasicChemicalProductMfgNec => AnzsicCode::Code1899,
            self::PolymerFilmAndSheetPackagingMaterialMfg => AnzsicCode::Code1911,
            self::RigidAndSemiRigidPolymerProductMfg => AnzsicCode::Code1912,
            self::PolymerFoamProductMfg => AnzsicCode::Code1913,
            self::TyreMfg => AnzsicCode::Code1914,
            self::AdhesiveMfg => AnzsicCode::Code1915,
            self::PaintAndCoatingsMfg => AnzsicCode::Code1916,
            self::OtherPolymerProductMfg => AnzsicCode::Code1919,
            self::NaturalRubberProductMfg => AnzsicCode::Code1920,
            self::GlassAndGlassProductMfg => AnzsicCode::Code2010,
            self::ClayBrickMfg => AnzsicCode::Code2021,
            self::OtherCeramicProductMfg => AnzsicCode::Code2029,
            self::CementAndLimeMfg => AnzsicCode::Code2031,
            self::PlasterProductMfg => AnzsicCode::Code2032,
            self::ReadyMixedConcreteMfg => AnzsicCode::Code2033,
            self::ConcreteProductMfg => AnzsicCode::Code2034,
            self::OtherNonMetallicMineralProductMfg => AnzsicCode::Code2090,
            self::IronSmeltingAndSteelMfg => AnzsicCode::Code2110,
            self::IronAndSteelCasting => AnzsicCode::Code2121,
            self::SteelPipeAndTubeMfg => AnzsicCode::Code2122,
            self::AluminaProduction => AnzsicCode::Code2131,
            self::AluminiumSmelting => AnzsicCode::Code2132,
            self::CopperSilverLeadAndZincSmeltingAndRefining => AnzsicCode::Code2133,
            self::OtherBasicNonFerrousMetalMfg => AnzsicCode::Code2139,
            self::NonFerrousMetalCasting => AnzsicCode::Code2141,
            self::AluminiumRollingDrawingExtruding => AnzsicCode::Code2142,
            self::OtherBasicNonFerrousMetalProductMfg => AnzsicCode::Code2149,
            self::IronAndSteelForging => AnzsicCode::Code2210,
            self::StructuralSteelFabricating => AnzsicCode::Code2221,
            self::PrefabricatedMetalBuildingMfg => AnzsicCode::Code2222,
            self::ArchitecturalAluminiumProductMfg => AnzsicCode::Code2223,
            self::MetalRoofAndGutteringMfgExceptAluminium => AnzsicCode::Code2224,
            self::OtherStructuralMetalProductMfg => AnzsicCode::Code2229,
            self::BoilerTankAndOtherHeavyGaugeMetalContainerMfg => AnzsicCode::Code2231,
            self::OtherMetalContainerMfg => AnzsicCode::Code2239,
            self::SheetMetalProductMfgExceptMetalStructuralAndContainerProducts => AnzsicCode::Code2240,
            self::SpringAndWireProductMfg => AnzsicCode::Code2291,
            self::NutBoltScrewAndRivetMfg => AnzsicCode::Code2292,
            self::MetalCoatingAndFinishing => AnzsicCode::Code2293,
            self::OtherFabricatedMetalProductMfgNec => AnzsicCode::Code2299,
            self::MotorVehicleMfg => AnzsicCode::Code2311,
            self::MotorVehicleBodyAndTrailerMfg => AnzsicCode::Code2312,
            self::AutomotiveElectricalComponentMfg => AnzsicCode::Code2313,
            self::OtherMotorVehiclePartsMfg => AnzsicCode::Code2319,
            self::ShipbuildingAndRepairServices => AnzsicCode::Code2391,
            self::BoatbuildingAndRepairServices => AnzsicCode::Code2392,
            self::RailwayRollingStockMfgAndRepairServices => AnzsicCode::Code2393,
            self::AircraftMfgAndRepairServices => AnzsicCode::Code2394,
            self::OtherTransportEquipmentMfgNec => AnzsicCode::Code2399,
            self::PhotographicOpticalAndOpthalmicEquipmentMfg => AnzsicCode::Code2411,
            self::MedicalAndSurgicalEquipmentMfg => AnzsicCode::Code2412,
            self::OtherProfessionalAndScientificEquipmentMfg => AnzsicCode::Code2419,
            self::ComputerAndElectronicOfficeEquipmentMfg => AnzsicCode::Code2421,
            self::CommunicationEquipmentMfg => AnzsicCode::Code2422,
            self::OtherElectronicEquipmentMfg => AnzsicCode::Code2429,
            self::ElectricCableAndWireMfg => AnzsicCode::Code2431,
            self::ElectricLightingEquipmentMfg => AnzsicCode::Code2432,
            self::OtherElectricalEquipmentMfg => AnzsicCode::Code2439,
            self::WhitewareApplianceMfg => AnzsicCode::Code2441,
            self::OtherDomesticApplianceMfg => AnzsicCode::Code2449,
            self::PumpAndCompressorMfg => AnzsicCode::Code2451,
            self::FixedSpaceHeatingCoolingVentilationEquipmentMfg => AnzsicCode::Code2452,
            self::AgriculturalMachineryAndEquipmentMfg => AnzsicCode::Code2461,
            self::MiningAndConstructionMachineryMfg => AnzsicCode::Code2462,
            self::MachineToolAndPartsMfg => AnzsicCode::Code2463,
            self::OtherSpecialisedMachineryAndEquipmentMfg => AnzsicCode::Code2469,
            self::LiftingAndMaterialHandlingEquipmentMfg => AnzsicCode::Code2491,
            self::OtherMachineryAndEquipmentMfgNec => AnzsicCode::Code2499,
            self::WoodenFurnitureAndUpholsteredSeatMfg => AnzsicCode::Code2511,
            self::MetalFurnitureMfg => AnzsicCode::Code2512,
            self::MattressMfg => AnzsicCode::Code2513,
            self::OtherFurnitureMfg => AnzsicCode::Code2519,
            self::JewelleryAndSilverwareMfg => AnzsicCode::Code2591,
            self::ToySportingAndRecreationalProductMfg => AnzsicCode::Code2592,
            self::OtherMfgNec => AnzsicCode::Code2599,
            self::FossilFuelElectricityGeneration => AnzsicCode::Code2611,
            self::HydroElectricityGeneration => AnzsicCode::Code2612,
            self::OtherElectricityGeneration => AnzsicCode::Code2619,
            self::ElectricityTransmission => AnzsicCode::Code2620,
            self::ElectricityDistribution => AnzsicCode::Code2630,
            self::OnSellingElectricityAndElectricityMarketOperation => AnzsicCode::Code2640,
            self::GasSupply => AnzsicCode::Code2700,
            self::WaterSupply => AnzsicCode::Code2811,
            self::SewerageAndDrainageServices => AnzsicCode::Code2812,
            self::SolidWasteCollectionServices => AnzsicCode::Code2911,
            self::OtherWasteCollectionServices => AnzsicCode::Code2919,
            self::WasteTreatmentAndDisposalServices => AnzsicCode::Code2921,
            self::WasteRemediationAndMaterialsRecoveryServices => AnzsicCode::Code2922,
            self::HouseConstruction => AnzsicCode::Code3011,
            self::OtherResidentialBuildingConstruction => AnzsicCode::Code3019,
            self::NonResidentialBuildingConstruction => AnzsicCode::Code3020,
            self::RoadAndBridgeConstruction => AnzsicCode::Code3101,
            self::OtherHeavyAndCivilEngineeringConstruction => AnzsicCode::Code3109,
            self::LandDevelopmentAndSubdivisions => AnzsicCode::Code3211,
            self::SitePreparationServices => AnzsicCode::Code3212,
            self::ConcretingServices => AnzsicCode::Code3221,
            self::BricklayingServices => AnzsicCode::Code3222,
            self::RoofingServices => AnzsicCode::Code3223,
            self::StructuralSteelErectionServices => AnzsicCode::Code3224,
            self::PlumbingServices => AnzsicCode::Code3231,
            self::ElectricalServices => AnzsicCode::Code3232,
            self::AirConditioningAndHeatingServices => AnzsicCode::Code3233,
            self::FireAndSecurityAlarmInstallationServices => AnzsicCode::Code3234,
            self::OtherBuildingInstallationServices => AnzsicCode::Code3239,
            self::PlasteringAndCeilingServices => AnzsicCode::Code3241,
            self::CarpentryServices => AnzsicCode::Code3242,
            self::TilingAndCarpetingServices => AnzsicCode::Code3243,
            self::PaintingAndDecoratingServices => AnzsicCode::Code3244,
            self::GlazingServices => AnzsicCode::Code3245,
            self::LandscapeConstructionServices => AnzsicCode::Code3291,
            self::HireOfConstructionMachineryWithOperator => AnzsicCode::Code3292,
            self::OtherConstructionServicesNec => AnzsicCode::Code3299,
            self::WoolWholesaling => AnzsicCode::Code3311,
            self::CerealGrainWholesaling => AnzsicCode::Code3312,
            self::OtherAgriculturalProductWholesaling => AnzsicCode::Code3319,
            self::PetroleumProductWholesaling => AnzsicCode::Code3321,
            self::MetalAndMineralWholesaling => AnzsicCode::Code3322,
            self::IndustrialAndAgriculturalChemicalProductWholesaling => AnzsicCode::Code3323,
            self::TimberWholesaling => AnzsicCode::Code3331,
            self::PlumbingGoodsWholesaling => AnzsicCode::Code3332,
            self::OtherHardwareGoodsWholesaling => AnzsicCode::Code3339,
            self::AgriculturalAndConstructionMachineryWholesaling => AnzsicCode::Code3411,
            self::OtherSpecialisedIndustrialMachineryAndEquipmentWholesaling => AnzsicCode::Code3419,
            self::ProfessionalAndScientificGoodsWholesaling => AnzsicCode::Code3491,
            self::ComputerAndComputerPeripheralWholesaling => AnzsicCode::Code3492,
            self::TelecommunicationGoodsWholesaling => AnzsicCode::Code3493,
            self::OtherElectricalAndElectronicGoodsWholesaling => AnzsicCode::Code3494,
            self::OtherMachineryAndEquipmentWholesalingNec => AnzsicCode::Code3499,
            self::CarWholesaling => AnzsicCode::Code3501,
            self::CommercialVehicleWholesaling => AnzsicCode::Code3502,
            self::TrailerAndOtherMotorVehicleWholesaling => AnzsicCode::Code3503,
            self::MotorVehicleNewPartsWholesaling => AnzsicCode::Code3504,
            self::MotorVehicleDismantlingAndUsedPartsWholesaling => AnzsicCode::Code3505,
            self::GeneralLineGroceryWholesaling => AnzsicCode::Code3601,
            self::MeatPoultryAndSmallgoodsWholesaling => AnzsicCode::Code3602,
            self::DairyProduceWholesaling => AnzsicCode::Code3603,
            self::FishAndSeafoodWholesaling => AnzsicCode::Code3604,
            self::FruitAndVegetableWholesaling => AnzsicCode::Code3605,
            self::LiquorAndTobaccoProductWholesaling => AnzsicCode::Code3606,
            self::OtherGroceryWholesaling => AnzsicCode::Code3609,
            self::TextileProductWholesaling => AnzsicCode::Code3711,
            self::ClothingAndFootwearWholesaling => AnzsicCode::Code3712,
            self::PharmaceuticalAndToiletryGoodsWholesaling => AnzsicCode::Code3720,
            self::FurnitureAndFloorCoveringsWholesaling => AnzsicCode::Code3731,
            self::JewelleryAndWatchWholesaling => AnzsicCode::Code3732,
            self::KitchenAndDiningwareWholesaling => AnzsicCode::Code3733,
            self::ToyAndSportingGoodsWholesaling => AnzsicCode::Code3734,
            self::BookAndMagazineWholesaling => AnzsicCode::Code3735,
            self::PaperProductWholesaling => AnzsicCode::Code3736,
            self::OtherGoodsWholesalingNec => AnzsicCode::Code3739,
            self::CommissionBasedWholesaling => AnzsicCode::Code3800,
            self::CarRetailing => AnzsicCode::Code3911,
            self::MotorCycleRetailing => AnzsicCode::Code3912,
            self::TrailerAndOtherMotorVehicleRetailing => AnzsicCode::Code3913,
            self::MotorVehiclePartsRetailing => AnzsicCode::Code3921,
            self::TyreRetailing => AnzsicCode::Code3922,
            self::FuelRetailing => AnzsicCode::Code4000,
            self::SupermarketAndGroceryStores => AnzsicCode::Code4110,
            self::FreshMeatFishAndPoultryRetailing => AnzsicCode::Code4121,
            self::FruitAndVegetableRetailing => AnzsicCode::Code4122,
            self::LiquorRetailing => AnzsicCode::Code4123,
            self::OtherSpecialisedFoodRetailing => AnzsicCode::Code4129,
            self::FurnitureRetailing => AnzsicCode::Code4211,
            self::FloorCoveringsRetailing => AnzsicCode::Code4212,
            self::HousewareRetailing => AnzsicCode::Code4213,
            self::ManchesterAndOtherTextileGoodsRetailing => AnzsicCode::Code4214,
            self::ElectricalElectronicAndGasApplianceRetailing => AnzsicCode::Code4221,
            self::ComputerAndComputerPeripheralRetailing => AnzsicCode::Code4222,
            self::OtherElectricalAndElectronicGoodsRetailing => AnzsicCode::Code4229,
            self::HardwareAndBuildingSuppliesRetailing => AnzsicCode::Code4231,
            self::GardenSuppliesRetailing => AnzsicCode::Code4232,
            self::SportAndCampingEquipmentRetailing => AnzsicCode::Code4241,
            self::EntertainmentMediaRetailing => AnzsicCode::Code4242,
            self::ToyAndGameRetailing => AnzsicCode::Code4243,
            self::NewspaperAndBookRetailing => AnzsicCode::Code4244,
            self::MarineEquipmentRetailing => AnzsicCode::Code4245,
            self::ClothingRetailing => AnzsicCode::Code4251,
            self::FootwearRetailing => AnzsicCode::Code4252,
            self::WatchAndJewelleryRetailing => AnzsicCode::Code4253,
            self::OtherPersonalAccessoryRetailing => AnzsicCode::Code4259,
            self::DepartmentStores => AnzsicCode::Code4260,
            self::PharmaceuticalCosmeticAndToiletryGoodsRetailing => AnzsicCode::Code4271,
            self::StationeryGoodsRetailing => AnzsicCode::Code4272,
            self::AntiqueAndUsedGoodsRetailing => AnzsicCode::Code4273,
            self::FlowerRetailing => AnzsicCode::Code4274,
            self::OtherStoreBasedRetailingNec => AnzsicCode::Code4279,
            self::NonStoreRetailing => AnzsicCode::Code4310,
            self::RetailCommissionBasedBuyingAndOrSelling => AnzsicCode::Code4320,
            self::Accommodation => AnzsicCode::Code4400,
            self::CafesAndRestaurants => AnzsicCode::Code4511,
            self::TakeawayFoodServices => AnzsicCode::Code4512,
            self::CateringServices => AnzsicCode::Code4513,
            self::PubsTavernAndBars => AnzsicCode::Code4520,
            self::ClubsHospitality => AnzsicCode::Code4530,
            self::RoadFreightTransport => AnzsicCode::Code4610,
            self::InterurbanAndRuralBusTransport => AnzsicCode::Code4621,
            self::UrbanBusTransportIncludingTramway => AnzsicCode::Code4622,
            self::TaxiAndOtherRoadTransport => AnzsicCode::Code4623,
            self::RailFreightTransport => AnzsicCode::Code4710,
            self::RailPassengerTransport => AnzsicCode::Code4720,
            self::WaterFreightTransport => AnzsicCode::Code4810,
            self::WaterPassengerTransport => AnzsicCode::Code4820,
            self::AirAndSpaceTransport => AnzsicCode::Code4900,
            self::ScenicAndSightseeingTransport => AnzsicCode::Code5010,
            self::PipelineTransport => AnzsicCode::Code5021,
            self::OtherTransportNec => AnzsicCode::Code5029,
            self::PostalServices => AnzsicCode::Code5101,
            self::CourierPickUpAndDeliveryServices => AnzsicCode::Code5102,
            self::StevedoringServices => AnzsicCode::Code5211,
            self::PortAndWaterTransportTerminalOperations => AnzsicCode::Code5212,
            self::OtherWaterTransportSupportServices => AnzsicCode::Code5219,
            self::AirportOperationsAndOtherAirTransportSupportServices => AnzsicCode::Code5220,
            self::CustomsAgencyServices => AnzsicCode::Code5291,
            self::FreightForwardingServices => AnzsicCode::Code5292,
            self::OtherTransportSupportServicesNec => AnzsicCode::Code5299,
            self::GrainStorageServices => AnzsicCode::Code5301,
            self::OtherWarehousingAndStorageServices => AnzsicCode::Code5309,
            self::NewspaperPublishing => AnzsicCode::Code5411,
            self::MagazineAndOtherPeriodicalPublishing => AnzsicCode::Code5412,
            self::BookPublishing => AnzsicCode::Code5413,
            self::DirectoryAndMailingListPublishing => AnzsicCode::Code5414,
            self::OtherPublishingExceptSoftwareMusicAndInternet => AnzsicCode::Code5419,
            self::SoftwarePublishing => AnzsicCode::Code5420,
            self::MotionPictureAndVideoProduction => AnzsicCode::Code5511,
            self::MotionPictureAndVideoDistribution => AnzsicCode::Code5512,
            self::MotionPictureExhibition => AnzsicCode::Code5513,
            self::PostProductionServicesAndOtherMotionPictureAndVideoActivities => AnzsicCode::Code5514,
            self::MusicPublishing => AnzsicCode::Code5521,
            self::MusicAndOtherSoundRecordingActivities => AnzsicCode::Code5522,
            self::RadioBroadcasting => AnzsicCode::Code5610,
            self::FreeToAirTelevisionBroadcasting => AnzsicCode::Code5621,
            self::CableAndOtherSubscriptionBroadcasting => AnzsicCode::Code5622,
            self::InternetPublishingAndBroadcasting => AnzsicCode::Code5700,
            self::WiredTelecommunicationsNetworkOperations => AnzsicCode::Code5801,
            self::OtherTelecommunicationsNetworkOperations => AnzsicCode::Code5802,
            self::OtherTelecommunicationsServices => AnzsicCode::Code5809,
            self::InternetServiceProvidersAndWebSearchPortals => AnzsicCode::Code5910,
            self::DataProcessingAndWebHostingServices => AnzsicCode::Code5921,
            self::ElectronicInformationStorageServices => AnzsicCode::Code5922,
            self::LibrariesAndArchives => AnzsicCode::Code6010,
            self::OtherInformationServices => AnzsicCode::Code6020,
            self::CentralBanking => AnzsicCode::Code6210,
            self::Banking => AnzsicCode::Code6221,
            self::BuildingSocietyOperation => AnzsicCode::Code6222,
            self::CreditUnionOperation => AnzsicCode::Code6223,
            self::OtherDepositoryFinancialIntermediation => AnzsicCode::Code6229,
            self::NonDepositoryFinancing => AnzsicCode::Code6230,
            self::FinancialAssetInvesting => AnzsicCode::Code6240,
            self::LifeInsurance => AnzsicCode::Code6310,
            self::HealthInsurance => AnzsicCode::Code6321,
            self::GeneralInsurance => AnzsicCode::Code6322,
            self::SuperannuationFunds => AnzsicCode::Code6330,
            self::FinancialAssetBrokingServices => AnzsicCode::Code6411,
            self::OtherAuxiliaryFinanceAndInvestmentServices => AnzsicCode::Code6419,
            self::AuxiliaryInsuranceServices => AnzsicCode::Code6420,
            self::PassengerCarRentalAndHiring => AnzsicCode::Code6611,
            self::OtherMotorVehicleAndTransportEquipmentRentalAndHiring => AnzsicCode::Code6619,
            self::FarmAnimalsAndBloodstockLeasing => AnzsicCode::Code6620,
            self::HeavyMachineryAndScaffoldingRentalAndHiring => AnzsicCode::Code6631,
            self::VideoAndOtherElectronicMediaRentalAndHiring => AnzsicCode::Code6632,
            self::OtherGoodsAndEquipmentRentalAndHiringNec => AnzsicCode::Code6639,
            self::NonFinancialIntangibleAssetsExceptCopyrightsLeasing => AnzsicCode::Code6640,
            self::ResidentialPropertyOperators => AnzsicCode::Code6711,
            self::NonResidentialPropertyOperators => AnzsicCode::Code6712,
            self::RealEstateServices => AnzsicCode::Code6720,
            self::ScientificResearchServices => AnzsicCode::Code6910,
            self::ArchitecturalServices => AnzsicCode::Code6921,
            self::SurveyingAndMappingServices => AnzsicCode::Code6922,
            self::EngineeringDesignAndEngineeringConsultingServices => AnzsicCode::Code6923,
            self::OtherSpecialisedDesignServices => AnzsicCode::Code6924,
            self::ScientificTestingAndAnalysisServices => AnzsicCode::Code6925,
            self::LegalServices => AnzsicCode::Code6931,
            self::AccountingServices => AnzsicCode::Code6932,
            self::AdvertisingServices => AnzsicCode::Code6940,
            self::MarketResearchAndStatisticalServices => AnzsicCode::Code6950,
            self::CorporateHeadOfficeManagementServices => AnzsicCode::Code6961,
            self::ManagementAdviceAndRelatedConsultingServices => AnzsicCode::Code6962,
            self::VeterinaryServices => AnzsicCode::Code6970,
            self::ProfessionalPhotographicServices => AnzsicCode::Code6991,
            self::OtherProfessionalScientificAndTechnicalServicesNec => AnzsicCode::Code6999,
            self::ComputerSystemDesignAndRelatedServices => AnzsicCode::Code7000,
            self::EmploymentPlacementAndRecruitmentServices => AnzsicCode::Code7211,
            self::LabourSupplyServices => AnzsicCode::Code7212,
            self::TravelAgencyServiceAndTourArrangementServices => AnzsicCode::Code7220,
            self::OfficeAdministrativeServices => AnzsicCode::Code7291,
            self::DocumentPreparationServices => AnzsicCode::Code7292,
            self::CreditReportingAndDebtCollectionServices => AnzsicCode::Code7293,
            self::CallCentreOperation => AnzsicCode::Code7294,
            self::OtherAdministrativeServicesNec => AnzsicCode::Code7299,
            self::BuildingAndOtherIndustrialCleaningServices => AnzsicCode::Code7311,
            self::BuildingPestControlServices => AnzsicCode::Code7312,
            self::GardeningServices => AnzsicCode::Code7313,
            self::PackagingServices => AnzsicCode::Code7320,
            self::CentralGovernmentAdministration => AnzsicCode::Code7510,
            self::StateGovernmentAdministration => AnzsicCode::Code7520,
            self::LocalGovernmentAdministration => AnzsicCode::Code7530,
            self::Justice => AnzsicCode::Code7504,
            self::DomesticGovernmentRepresentation => AnzsicCode::Code7551,
            self::ForeignGovernmentRepresentation => AnzsicCode::Code7552,
            self::Defence => AnzsicCode::Code7600,
            self::PoliceServices => AnzsicCode::Code7711,
            self::InvestigationAndSecurityServices => AnzsicCode::Code7712,
            self::FireProtectionAndOtherEmergencyServices => AnzsicCode::Code7713,
            self::CorrectionalAndDetentionServices => AnzsicCode::Code7714,
            self::OtherPublicOrderAndSafetyServices => AnzsicCode::Code7719,
            self::RegulatoryServices => AnzsicCode::Code7720,
            self::PreschoolEducation => AnzsicCode::Code8010,
            self::PrimaryEducation => AnzsicCode::Code8021,
            self::SecondaryEducation => AnzsicCode::Code8022,
            self::CombinedPrimaryAndSecondaryEducation => AnzsicCode::Code8023,
            self::SpecialSchoolEducation => AnzsicCode::Code8024,
            self::TechnicalAndVocationalEducationAndTraining => AnzsicCode::Code8101,
            self::HigherEducation => AnzsicCode::Code8102,
            self::SportsAndPhysicalRecreationInstruction => AnzsicCode::Code8211,
            self::ArtsEducation => AnzsicCode::Code8212,
            self::AdultCommunityAndOtherEducationNec => AnzsicCode::Code8219,
            self::EducationalSupportServices => AnzsicCode::Code8220,
            self::HospitalsExceptPsychiatricHospitals => AnzsicCode::Code8401,
            self::PsychiatricHospitals => AnzsicCode::Code8402,
            self::GeneralPracticeMedicalServices => AnzsicCode::Code8511,
            self::SpecialistMedicalServices => AnzsicCode::Code8512,
            self::PathologyAndDiagnosticImagingServices => AnzsicCode::Code8520,
            self::DentalServices => AnzsicCode::Code8531,
            self::OptometryAndOpticalDispensing => AnzsicCode::Code8532,
            self::PhysiotherapyServices => AnzsicCode::Code8533,
            self::ChiropracticAndOsteopathicServices => AnzsicCode::Code8534,
            self::OtherAlliedHealthServices => AnzsicCode::Code8539,
            self::AmbulanceServices => AnzsicCode::Code8591,
            self::OtherHealthCareServicesNec => AnzsicCode::Code8599,
            self::AgedCareResidentialServices => AnzsicCode::Code8601,
            self::OtherResidentialCareServices => AnzsicCode::Code8609,
            self::ChildCareServices => AnzsicCode::Code8710,
            self::OtherSocialAssistanceServices => AnzsicCode::Code8790,
            self::MuseumOperation => AnzsicCode::Code8910,
            self::ZoologicalAndBotanicalGardensOperation => AnzsicCode::Code8921,
            self::NatureReservesAndConservationParksOperation => AnzsicCode::Code8922,
            self::PerformingArtsOperation => AnzsicCode::Code9001,
            self::CreativeArtistsMusiciansWritersAndPerformers => AnzsicCode::Code9002,
            self::PerformingArtsVenueOperation => AnzsicCode::Code9003,
            self::HealthAndFitnessCentresAndGymnasiaOperation => AnzsicCode::Code9111,
            self::SportsAndPhysicalRecreationClubsAndSportsProfessionals => AnzsicCode::Code9112,
            self::SportsAndPhysicalRecreationVenuesGroundsAndFacilitiesOperation => AnzsicCode::Code9113,
            self::SportsAndPhysicalRecreationAdministrativeService => AnzsicCode::Code9114,
            self::HorseAndDogRacingAdministrationAndTrackOperations => AnzsicCode::Code9121,
            self::OtherHorseAndDogRacingActivities => AnzsicCode::Code9129,
            self::AmusementParksAndCentresOperation => AnzsicCode::Code9131,
            self::AmusementAndOtherRecreationalActivitiesNec => AnzsicCode::Code9139,
            self::CasinoOperation => AnzsicCode::Code9201,
            self::LotteryOperation => AnzsicCode::Code9202,
            self::OtherGamblingActivities => AnzsicCode::Code9209,
            self::AutomotiveElectricalServices => AnzsicCode::Code9411,
            self::AutomotiveBodyPaintAndInteriorRepair => AnzsicCode::Code9412,
            self::OtherAutomotiveRepairAndMaintenance => AnzsicCode::Code9419,
            self::DomesticApplianceAndRepairAndMaintenance => AnzsicCode::Code9421,
            self::ElectronicExceptDomesticApplianceAndPrecisionEquipmentRepairAndMaintenance => AnzsicCode::Code9422,
            self::OtherMachineryAndEquipmentRepairMaintenance => AnzsicCode::Code9429,
            self::ClothingAndFootwearRepair => AnzsicCode::Code9491,
            self::OtherRepairAndMaintenanceNec => AnzsicCode::Code9499,
            self::HairdressingAndBeautyServices => AnzsicCode::Code9511,
            self::DietAndWeightReductionCentreOperation => AnzsicCode::Code9512,
            self::FuneralCrematoriumAndCemeteryServices => AnzsicCode::Code9520,
            self::LaundryAndDryCleaningServices => AnzsicCode::Code9531,
            self::PhotographicFilmProcessing => AnzsicCode::Code9532,
            self::ParkingServices => AnzsicCode::Code9533,
            self::BrothelKeepingAndProstitutionServices => AnzsicCode::Code9534,
            self::OtherPersonalServicesNec => AnzsicCode::Code9539,
            self::ReligiousServices => AnzsicCode::Code9540,
            self::BusinessAndProfessionalAssociationServices => AnzsicCode::Code9551,
            self::LabourAssociationServices => AnzsicCode::Code9552,
            self::OtherInterestGroupServicesNec => AnzsicCode::Code9559,
            self::PrivateHouseholdsEmployingStaff => AnzsicCode::Code9601,
            self::UndifferentiatedGoodsProducingActivitiesOfPrivateHouseholdsForOwnUse => AnzsicCode::Code9602,
            self::UndifferentiatedServiceProducingActivitiesOfPrivateHouseholdsForOwnUse => AnzsicCode::Code9603,
            default => throw new RuntimeException('Unable to map ANZSIC description to code.')
        };
    }
}
