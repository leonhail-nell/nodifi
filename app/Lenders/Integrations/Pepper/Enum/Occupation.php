<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Occupation: string
{
    use TriesFromNull;

    case ChiefExecutiveorManagingDirector = 'Chief Executive or Managing Director';

    case CorporateGeneralManager = 'Corporate General Manager';

    case DefenceForceSeniorOfficer = 'Defence Force Senior Officer';

    case LocalGovernmentLegislator = 'Local Government Legislator';

    case MemberofParliament = 'Member of Parliament';

    case Legislatorsnec = 'Legislators nec';

    case AquacultureFarmer = 'Aquaculture Farmer';

    case CottonGrower = 'Cotton Grower';

    case FlowerGrower = 'Flower Grower';

    case FruitorNutGrower = 'Fruit or Nut Grower';

    case GrainOilseedorPastureGrowerAusFieldCropGrowerNZ = 'Grain, Oilseed or Pasture Grower (Aus) Field Crop Grower (NZ)';

    case GrapeGrower = 'Grape Grower';

    case MixedCropFarmer = 'Mixed Crop Farmer';

    case SugarCaneGrower = 'Sugar Cane Grower';

    case TurfGrower = 'Turf Grower';

    case VegetableGrowerAusMarketGardenerNZ = 'Vegetable Grower (Aus) Market Gardener (NZ)';

    case CropFarmersnec = 'Crop Farmers nec';

    case Apiarist = 'Apiarist';

    case BeefCattleFarmer = 'Beef Cattle Farmer';

    case DairyCattleFarmer = 'Dairy Cattle Farmer';

    case DeerFarmer = 'Deer Farmer';

    case GoatFarmer = 'Goat Farmer';

    case HorseBreeder = 'Horse Breeder';

    case MixedLivestockFarmer = 'Mixed Livestock Farmer';

    case PigFarmer = 'Pig Farmer';

    case CarDetailer = 'Car Detailer';

    case CommercialCleaner = 'Commercial Cleaner';

    case PoultryFarmer = 'Poultry Farmer';

    case DomesticCleaner = 'Domestic Cleaner';

    case SheepFarmer = 'Sheep Farmer';

    case LivestockFarmersnec = 'Livestock Farmers nec';

    case CommercialHousekeeper = 'Commercial Housekeeper';

    case DomesticHousekeeper = 'Domestic Housekeeper';

    case MixedCropandLivestockFarmer = 'Mixed Crop and Livestock Farmer';

    case LaundryWorkerGeneral = 'Laundry Worker (General)';

    case Drycleaner = 'Drycleaner';

    case IronerorPresser = 'Ironer or Presser';

    case CarpetCleaner = 'Carpet Cleaner';

    case WindowCleaner = 'Window Cleaner';

    case Cleanersnec = 'Cleaners nec';

    case SalesandMarketingManager = 'Sales and Marketing Manager';

    case AdvertisingManager = 'Advertising Manager';

    case BuildersLabourer = 'Builder\'s Labourer';

    case PublicRelationsManager = 'Public Relations Manager';

    case DrainageSewerageandStormwaterLabourer = 'Drainage, Sewerage and Stormwater Labourer';

    case EarthmovingLabourer = 'Earthmoving Labourer';

    case PlumbersAssistant = 'Plumber\'s Assistant';

    case Concreter = 'Concreter';

    case CorporateServicesManager = 'Corporate Services Manager';

    case Fencer = 'Fencer';

    case FinanceManager = 'Finance Manager';

    case BuildingInsulationInstaller = 'Building Insulation Installer';

    case HomeImprovementInstaller = 'Home Improvement Installer';

    case PavingandSurfacingLabourer = 'Paving and Surfacing Labourer';

    case HumanResourceManager = 'Human Resource Manager';

    case RailwayTrackWorker = 'Railway Track Worker';

    case ConstructionRigger = 'Construction Rigger';

    case PolicyandPlanningManager = 'Policy and Planning Manager';

    case Scaffolder = 'Scaffolder';

    case ResearchandDevelopmentManager = 'Research and Development Manager';

    case ConstructionProjectManager = 'Construction Project Manager';

    case ProjectBuilder = 'Project Builder';

    case SteelFixer = 'Steel Fixer';

    case StructuralSteelErector = 'Structural Steel Erector';

    case EngineeringManager = 'Engineering Manager';

    case CraneChaser = 'Crane Chaser';

    case DrillersAssistant = 'Driller\'s Assistant';

    case Lagger = 'Lagger';

    case MiningSupportWorker = 'Mining Support Worker';

    case SurveyorsAssistant = 'Surveyor\'s Assistant';

    case ImporterorExporter = 'Importer or Exporter';

    case Wholesaler = 'Wholesaler';

    case Manufacturer = 'Manufacturer';

    case BakingFactoryWorker = 'Baking Factory Worker';

    case BreweryWorker = 'Brewery Worker';

    case ConfectioneryMaker = 'Confectionery Maker';

    case DairyProductsMaker = 'Dairy Products Maker';

    case FruitandVegetableFactoryWorker = 'Fruit and Vegetable Factory Worker';

    case GrainMillWorker = 'Grain Mill Worker';

    case ProductionManagerForestry = 'Production Manager (Forestry)';

    case SugarMillWorker = 'Sugar Mill Worker';

    case WineryCellarHand = 'Winery Cellar Hand';

    case ProductionManagerManufacturing = 'Production Manager (Manufacturing)';

    case FoodandDrinkFactoryWorkersnec = 'Food and Drink Factory Workers nec';

    case ProductionManagerMining = 'Production Manager (Mining)';

    case MeatBonerandSlicer = 'Meat Boner and Slicer';

    case Slaughterer = 'Slaughterer';

    case SupplyandDistributionManager = 'Supply and Distribution Manager';

    case ProcurementManager = 'Procurement Manager';

    case MeatProcessWorker = 'Meat Process Worker';

    case PoultryProcessWorker = 'Poultry Process Worker';

    case SeafoodProcessWorker = 'Seafood Process Worker';

    case ChildCareCentreManager = 'Child Care Centre Manager';

    case ChocolatePacker = 'Chocolate Packer';

    case ContainerFiller = 'Container Filler';

    case FruitandVegetablePacker = 'Fruit and Vegetable Packer';

    case MeatPacker = 'Meat Packer';

    case MedicalAdministratorAusMedicalSuperintendentNZ = 'Medical Administrator (Aus) Medical Superintendent (NZ)';

    case SeafoodPacker = 'Seafood Packer';

    case Packersnec = 'Packers nec';

    case ProductAssembler = 'Product Assembler';

    case NursingClinicalDirector = 'Nursing Clinical Director';

    case PrimaryHealthOrganisationManager = 'Primary Health Organisation Manager';

    case WelfareCentreManager = 'Welfare Centre Manager';

    case HealthandWelfareServicesManagersnec = 'Health and Welfare Services Managers nec';

    case SchoolPrincipal = 'School Principal';

    case MetalEngineeringProcessWorker = 'Metal Engineering Process Worker';

    case PlasticsFactoryWorker = 'Plastics Factory Worker';

    case RubberFactoryWorker = 'Rubber Factory Worker';

    case FacultyHead = 'Faculty Head';

    case RegionalEducationManager = 'Regional Education Manager';

    case ProductExaminer = 'Product Examiner';

    case EducationManagersnec = 'Education Managers nec';

    case ProductGrader = 'Product Grader';

    case ProductTester = 'Product Tester';

    case PaperandPulpMillWorker = 'Paper and Pulp Mill Worker';

    case SawmillorTimberYardWorker = 'Sawmill or Timber Yard Worker';

    case WoodandWoodProductsFactoryWorker = 'Wood and Wood Products Factory Worker';

    case ChiefInformationOfficer = 'Chief Information Officer';

    case ICTProjectManager = 'ICT Project Manager';

    case CementandConcretePlantWorker = 'Cement and Concrete Plant Worker';

    case ChemicalPlantWorker = 'Chemical Plant Worker';

    case ICTManagersnec = 'ICT Managers nec';

    case ClayProcessingFactoryWorker = 'Clay Processing Factory Worker';

    case FabricandTextileFactoryWorker = 'Fabric and Textile Factory Worker';

    case FootwearFactoryWorker = 'Footwear Factory Worker';

    case GlassProcessingWorker = 'Glass Processing Worker';

    case HideandSkinProcessingWorker = 'Hide and Skin Processing Worker';

    case RecyclingWorker = 'Recycling Worker';

    case FactoryProcessWorkersnec = 'Factory Process Workers nec';

    case CommissionedDefenseForceOfficer = 'Commissioned Defense Force Officer';

    case AquacultureWorker = 'Aquaculture Worker';

    case CommissionedFireOfficer = 'Commissioned Fire Officer';

    case FruitorNutFarmWorker = 'Fruit or Nut Farm Worker';

    case FruitorNutPicker = 'Fruit or Nut Picker';

    case CommissionedPoliceOfficer = 'Commissioned Police Officer';

    case GrainOilseedorPastureFarmWorkerAusFieldCropFarmWorkerNZ = 'Grain, Oilseed or Pasture Farm Worker (Aus) Field Crop Farm Worker (NZ)';

    case VegetableFarmWorkerAusMarketGardenWorkerNZ = 'Vegetable Farm Worker (Aus) Market Garden Worker (NZ)';

    case VegetablePicker = 'Vegetable Picker';

    case VineyardWorker = 'Vineyard Worker';

    case MushroomPicker = 'Mushroom Picker';

    case CropFarmWorkersnec = 'Crop Farm Workers nec';

    case SeniorNonCommissionedDefenceForceMember = 'Senior Non-commissioned Defence Force Member';

    case ForestryWorker = 'Forestry Worker';

    case LoggingAssistant = 'Logging Assistant';

    case TreeFaller = 'Tree Faller';

    case ArtsAdministratororManager = 'Arts Administrator or Manager';

    case GardenLabourer = 'Garden Labourer';

    case HorticulturalNurseryAssistant = 'Horticultural Nursery Assistant';

    case EnvironmentalManager = 'Environmental Manager';

    case LaboratoryManager = 'Laboratory Manager';

    case BeefCattleFarmWorker = 'Beef Cattle Farm Worker';

    case DairyCattleFarmWorker = 'Dairy Cattle Farm Worker';

    case QualityAssuranceManager = 'Quality Assurance Manager';

    case MixedLivestockFarmWorker = 'Mixed Livestock Farm Worker';

    case PoultryFarmWorker = 'Poultry Farm Worker';

    case SheepFarmWorker = 'Sheep Farm Worker';

    case SportsAdministrator = 'Sports Administrator';

    case Stablehand = 'Stablehand';

    case WoolHandler = 'Wool Handler';

    case SpecialistManagersnec = 'Specialist Managers nec';

    case LivestockFarmWorkersnec = 'Livestock Farm Workers nec';

    case MixedCropandLivestockFarmWorker = 'Mixed Crop and Livestock Farm Worker';

    case HunterTrapper = 'Hunter-Trapper';

    case PestController = 'Pest Controller';

    case FarmForestryandGardenWorkersnec = 'Farm, Forestry and Garden Workers nec';

    case FastFoodCook = 'Fast Food Cook';

    case CafeorRestaurantManager = 'Cafe or Restaurant Manager';

    case PastrycooksAssistant = 'Pastrycook\'s Assistant';

    case FoodTradesAssistantsnec = 'Food Trades Assistants nec';

    case Kitchenhand = 'Kitchenhand';

    case CaravanParkandCampingGroundManager = 'Caravan Park and Camping Ground Manager';

    case FreightHandlerRailorRoad = 'Freight Handler (Rail or Road)';

    case TruckDriversOffsider = 'Truck Driver\'s Offsider';

    case WatersideWorker = 'Waterside Worker';

    case ShelfFiller = 'Shelf Filler';

    case HotelorMotelManager = 'Hotel or Motel Manager';

    case Caretaker = 'Caretaker';

    case DeckHand = 'Deck Hand';

    case FishingHand = 'Fishing Hand';

    case Handyperson = 'Handyperson';

    case MotorVehiclePartsandAccessoriesFitterGeneral = 'Motor Vehicle Parts and Accessories Fitter (General)';

    case Autoglazier = 'Autoglazier';

    case ExhaustandMufflerRepairer = 'Exhaust and Muffler Repairer';

    case RadiatorRepairer = 'Radiator Repairer';

    case TyreFitter = 'Tyre Fitter';

    case LicensedClubManager = 'Licensed Club Manager';

    case PrintersAssistant = 'Printer\'s Assistant';

    case PrintingTableWorker = 'Printing Table Worker';

    case BedandBreakfastOperator = 'Bed and Breakfast Operator';

    case RetirementVillageManager = 'Retirement Village Manager';

    case RecyclingorRubbishCollector = 'Recycling or Rubbish Collector';

    case VendingMachineAttendant = 'Vending Machine Attendant';

    case AccommodationandHospitalityManagersnec = 'Accommodation and Hospitality Managers nec';

    case BicycleMechanic = 'Bicycle Mechanic';

    case CarParkAttendant = 'Car Park Attendant';

    case CrossingSupervisor = 'Crossing Supervisor';

    case ElectricalorTelecommunicationsTradesAssistant = 'Electrical or Telecommunications Trades Assistant';

    case LeafletorNewspaperDeliverer = 'Leaflet or Newspaper Deliverer';

    case MechanicsAssistant = 'Mechanic\'s Assistant';

    case RailwaysAssistant = 'Railways Assistant';

    case SignErector = 'Sign Erector';

    case TicketCollectororUsher = 'Ticket Collector or Usher';

    case TrolleyCollector = 'Trolley Collector';

    case RoadTrafficController = 'Road Traffic Controller';

    case Labourersnec = 'Labourers nec';

    case AmbulanceOfficer = 'Ambulance Officer';

    case IntensiveCareAmbulanceParamedicAusAmbulanceParamedicNZ = 'Intensive Care Ambulance Paramedic (Aus) Ambulance Paramedic (NZ)';

    case RetailManagerGeneral = 'Retail Manager (General)';

    case AntiqueDealer = 'Antique Dealer';

    case BettingAgencyManager = 'Betting Agency Manager';

    case HairorBeautySalonManager = 'Hair or Beauty Salon Manager';

    case PostOfficeManager = 'Post Office Manager';

    case TravelAgencyManager = 'Travel Agency Manager';

    case AmusementCentreManager = 'Amusement Centre Manager';

    case FitnessCentreManager = 'Fitness Centre Manager';

    case SportsCentreManager = 'Sports Centre Manager';

    case CallorContactCentreManager = 'Call or Contact Centre Manager';

    case CustomerServiceManager = 'Customer Service Manager';

    case ConferenceandEventOrganiser = 'Conference and Event Organiser';

    case DentalHygienist = 'Dental Hygienist';

    case FleetManager = 'Fleet Manager';

    case RailwayStationManager = 'Railway Station Manager';

    case DentalProsthetist = 'Dental Prosthetist';

    case DentalTechnician = 'Dental Technician';

    case TransportCompanyManager = 'Transport Company Manager';

    case DentalTherapist = 'Dental Therapist';

    case BoardingKennelorCatteryOperator = 'Boarding Kennel or Cattery Operator';

    case CinemaorTheatreManager = 'Cinema or Theatre Manager';

    case FacilitiesManager = 'Facilities Manager';

    case DiversionalTherapist = 'Diversional Therapist';

    case FinancialInstitutionBranchManager = 'Financial Institution Branch Manager';

    case EquipmentHireManager = 'Equipment Hire Manager';

    case EnrolledNurse = 'Enrolled Nurse';

    case HospitalityRetailandServiceManagersnec = 'Hospitality, Retail and Service Managers nec';

    case MothercraftNurse = 'Mothercraft Nurse';

    case AboriginalandTorresStraitIslanderHealthWorker = 'Aboriginal and Torres Strait Islander Health Worker';

    case Actor = 'Actor';

    case KaiawhinaHauoraMaoriHealthAssistant = 'Kaiawhina (Hauora) (Maori Health Assistant)';

    case DancerorChoreographer = 'Dancer or Choreographer';

    case EntertainerorVarietyArtist = 'Entertainer or Variety Artist';

    case ActorsDancersandOtherEntertainersnec = 'Actors, Dancers and Other Entertainers nec';

    case MassageTherapist = 'Massage Therapist';

    case Composer = 'Composer';

    case MusicDirector = 'Music Director';

    case CommunityWorker = 'Community Worker';

    case MusicianInstrumental = 'Musician (Instrumental)';

    case DisabilitiesServicesOfficer = 'Disabilities Services Officer';

    case Singer = 'Singer';

    case FamilySupportWorker = 'Family Support Worker';

    case MusicProfessionalsnec = 'Music Professionals nec';

    case ParoleorProbationOfficer = 'Parole or Probation Officer';

    case ResidentialCareOfficer = 'Residential Care Officer';

    case Photographer = 'Photographer';

    case YouthWorker = 'Youth Worker';

    case PainterVisualArts = 'Painter (Visual Arts)';

    case PotterorCeramicArtist = 'Potter or Ceramic Artist';

    case Sculptor = 'Sculptor';

    case VisualArtsandCraftsProfessionalsnec = 'Visual Arts and Crafts Professionals nec';

    case ArtisticDirector = 'Artistic Director';

    case MediaProducerexcludingVideo = 'Media Producer (excluding Video)';

    case RadioPresenter = 'Radio Presenter';

    case TelevisionPresenter = 'Television Presenter';

    case Author = 'Author';

    case BookorScriptEditor = 'Book or Script Editor';

    case ArtDirectorFilmTelevisionorStage = 'Art Director (Film, Television or Stage)';

    case DirectorFilmTelevisionRadioorStage = 'Director (Film, Television, Radio or Stage)';

    case DirectorofPhotography = 'Director of Photography';

    case FilmandVideoEditor = 'Film and Video Editor';

    case ProgramDirectorTelevisionorRadio = 'Program Director (Television or Radio)';

    case ChildCareWorker = 'Child Care Worker';

    case StageManager = 'Stage Manager';

    case FamilyDayCareWorker = 'Family Day Care Worker';

    case Nanny = 'Nanny';

    case TechnicalDirector = 'Technical Director';

    case VideoProducer = 'Video Producer';

    case OutofSchoolHoursCareWorker = 'Out of School Hours Care Worker';

    case FilmTelevisionRadioandStageDirectorsnec = 'Film, Television, Radio and Stage Directors nec';

    case Copywriter = 'Copywriter';

    case NewspaperorPeriodicalEditor = 'Newspaper or Periodical Editor';

    case PrintJournalist = 'Print Journalist';

    case AboriginalandTorresStraitIslanderEducationWorker = 'Aboriginal and Torres Strait Islander Education Worker';

    case RadioJournalist = 'Radio Journalist';

    case TechnicalWriter = 'Technical Writer';

    case TelevisionJournalist = 'Television Journalist';

    case IntegrationAide = 'Integration Aide';

    case JournalistsandOtherWritersnec = 'Journalists and Other Writers nec';

    case KaiawhinaKohangaReoMaoriLanguageNestAssistant = 'Kaiawhina Kohanga Reo (Maori Language Nest Assistant)';

    case KaiawhinaKuraKaupapaMaoriMaoriMediumSchoolAssistant = 'Kaiawhina Kura Kaupapa Maori (Maori-medium School Assistant)';

    case PreschoolAide = 'Preschool Aide';

    case AccountantGeneral = 'Accountant (General)';

    case ManagementAccountant = 'Management Accountant';

    case TeachersAide = 'Teachers\' Aide';

    case TaxationAccountant = 'Taxation Accountant';

    case CompanySecretary = 'Company Secretary';

    case CorporateTreasurer = 'Corporate Treasurer';

    case ExternalAuditor = 'External Auditor';

    case InternalAuditor = 'Internal Auditor';

    case AgedorDisabledCarer = 'Aged or Disabled Carer';

    case DentalAssistant = 'Dental Assistant';

    case CommoditiesTrader = 'Commodities Trader';

    case FinanceBroker = 'Finance Broker';

    case InsuranceBroker = 'Insurance Broker';

    case FinancialBrokersnec = 'Financial Brokers nec';

    case HospitalOrderly = 'Hospital Orderly';

    case NursingSupportWorker = 'Nursing Support Worker';

    case FinancialMarketDealer = 'Financial Market Dealer';

    case FuturesTrader = 'Futures Trader';

    case StockbrokingDealer = 'Stockbroking Dealer';

    case PersonalCareAssistant = 'Personal Care Assistant';

    case FinancialDealersnec = 'Financial Dealers nec';

    case TherapyAide = 'Therapy Aide';

    case FinancialInvestmentAdviser = 'Financial Investment Adviser';

    case FinancialInvestmentManager = 'Financial Investment Manager';

    case ChildorYouthResidentialCareAssistant = 'Child or Youth Residential Care Assistant';

    case HostelParent = 'Hostel Parent';

    case HumanResourceAdviser = 'Human Resource Adviser';

    case RefugeWorker = 'Refuge Worker';

    case RecruitmentConsultant = 'Recruitment Consultant';

    case WorkplaceRelationsAdviser = 'Workplace Relations Adviser';

    case ICTTrainer = 'ICT Trainer';

    case BarAttendant = 'Bar Attendant';

    case Barista = 'Barista';

    case TrainingandDevelopmentProfessional = 'Training and Development Professional';

    case CafeWorker = 'Cafe Worker';

    case Actuary = 'Actuary';

    case Mathematician = 'Mathematician';

    case Statistician = 'Statistician';

    case GamingWorker = 'Gaming Worker';

    case Archivist = 'Archivist';

    case GalleryorMuseumCurator = 'Gallery or Museum Curator';

    case HotelServiceManager = 'Hotel Service Manager';

    case HealthInformationManager = 'Health Information Manager';

    case RecordsManager = 'Records Manager';

    case Economist = 'Economist';

    case Waiter = 'Waiter';

    case IntelligenceOfficer = 'Intelligence Officer';

    case BarUsefulorBusser = 'Bar Useful or Busser';

    case DoorpersonorLuggagePorter = 'Doorperson or Luggage Porter';

    case HospitalityWorkersnec = 'Hospitality Workers nec';

    case PolicyAnalyst = 'Policy Analyst';

    case LandEconomist = 'Land Economist';

    case Valuer = 'Valuer';

    case Librarian = 'Librarian';

    case DefenceForceMemberOtherRanks = 'Defence Force Member - Other Ranks';

    case ManagementConsultant = 'Management Consultant';

    case OrganisationandMethodsAnalyst = 'Organisation and Methods Analyst';

    case EmergencyServiceWorker = 'Emergency Service Worker';

    case ElectorateOfficer = 'Electorate Officer';

    case FireFighter = 'Fire Fighter';

    case LiaisonOfficer = 'Liaison Officer';

    case MigrationAgentAusImmigrationConsultantNZ = 'Migration Agent (Aus) Immigration Consultant (NZ)';

    case Detective = 'Detective';

    case PatentsExaminer = 'Patents Examiner';

    case PoliceOfficer = 'Police Officer';

    case InformationandOrganisationProfessionalsnec = 'Information and Organisation Professionals nec';

    case PrisonOfficer = 'Prison Officer';

    case AdvertisingSpecialist = 'Advertising Specialist';

    case MarketResearchAnalyst = 'Market Research Analyst';

    case MarketingSpecialist = 'Marketing Specialist';

    case AlarmSecurityorSurveillanceMonitor = 'Alarm, Security or Surveillance Monitor';

    case ArmouredCarEscort = 'Armoured Car Escort';

    case ICTAccountManager = 'ICT Account Manager';

    case CrowdController = 'Crowd Controller';

    case ICTBusinessDevelopmentManager = 'ICT Business Development Manager';

    case PrivateInvestigator = 'Private Investigator';

    case ICTSalesRepresentative = 'ICT Sales Representative';

    case RetailLossPreventionOfficer = 'Retail Loss Prevention Officer';

    case SecurityConsultant = 'Security Consultant';

    case PublicRelationsProfessional = 'Public Relations Professional';

    case SecurityOfficer = 'Security Officer';

    case SecurityOfficersandGuardsnec = 'Security Officers and Guards nec';

    case SalesRepresentativeIndustrialProducts = 'Sales Representative (Industrial Products)';

    case SalesRepresentativeMedicalandPharmaceuticalProducts = 'Sales Representative (Medical and Pharmaceutical Products)';

    case TechnicalSalesRepresentativesnec = 'Technical Sales Representatives nec';

    case BeautyTherapist = 'Beauty Therapist';

    case AeroplanePilot = 'Aeroplane Pilot';

    case AirTrafficController = 'Air Traffic Controller';

    case DrivingInstructor = 'Driving Instructor';

    case FlyingInstructor = 'Flying Instructor';

    case FuneralDirector = 'Funeral Director';

    case HelicopterPilot = 'Helicopter Pilot';

    case FuneralWorkersnec = 'Funeral Workers nec';

    case AirTransportProfessionalsnec = 'Air Transport Professionals nec';

    case GalleryorMuseumGuide = 'Gallery or Museum Guide';

    case TourGuide = 'Tour Guide';

    case MasterFisher = 'Master Fisher';

    case ShipsEngineer = 'Ship\'s Engineer';

    case ShipsMaster = 'Ship\'s Master';

    case ShipsOfficer = 'Ship\'s Officer';

    case MarineSurveyor = 'Marine Surveyor';

    case MarineTransportProfessionalsnec = 'Marine Transport Professionals nec';

    case NaturalRemedyConsultant = 'Natural Remedy Consultant';

    case WeightLossConsultant = 'Weight Loss Consultant';

    case HerbalistWestern = 'Herbalist (Western)';

    case Architect = 'Architect';

    case TouristInformationOfficer = 'Tourist Information Officer';

    case LandscapeArchitect = 'Landscape Architect';

    case TravelConsultant = 'Travel Consultant';

    case Surveyor = 'Surveyor';

    case Cartographer = 'Cartographer';

    case OtherSpatialScientist = 'Other Spatial Scientist';

    case FlightAttendant = 'Flight Attendant';

    case TravelAttendantsnec = 'Travel Attendants nec';

    case FashionDesigner = 'Fashion Designer';

    case IndustrialDesigner = 'Industrial Designer';

    case CivilCelebrant = 'Civil Celebrant';

    case JewelleryDesigner = 'Jewellery Designer';

    case HairorBeautySalonAssistant = 'Hair or Beauty Salon Assistant';

    case GraphicDesigner = 'Graphic Designer';

    case SexWorkerorEscort = 'Sex Worker or Escort';

    case Illustrator = 'Illustrator';

    case BodyArtist = 'Body Artist';

    case MultimediaDesigner = 'Multimedia Designer';

    case FirstAidTrainer = 'First Aid Trainer';

    case WebDesigner = 'Web Designer';

    case ReligiousAssistant = 'Religious Assistant';

    case PersonalServiceWorkersnec = 'Personal Service Workers nec';

    case InteriorDesigner = 'Interior Designer';

    case UrbanandRegionalPlanner = 'Urban and Regional Planner';

    case FitnessInstructor = 'Fitness Instructor';

    case ChemicalEngineer = 'Chemical Engineer';

    case BungyJumpMaster = 'Bungy Jump Master';

    case MaterialsEngineer = 'Materials Engineer';

    case FishingGuide = 'Fishing Guide';

    case HuntingGuide = 'Hunting Guide';

    case CivilEngineer = 'Civil Engineer';

    case GeotechnicalEngineer = 'Geotechnical Engineer';

    case MountainorGlacierGuide = 'Mountain or Glacier Guide';

    case QuantitySurveyor = 'Quantity Surveyor';

    case OutdoorAdventureInstructor = 'Outdoor Adventure Instructor';

    case StructuralEngineer = 'Structural Engineer';

    case TrekkingGuide = 'Trekking Guide';

    case TransportEngineer = 'Transport Engineer';

    case WhitewaterRaftingGuide = 'Whitewater Rafting Guide';

    case ElectricalEngineer = 'Electrical Engineer';

    case OutdoorAdventureGuidesnec = 'Outdoor Adventure Guides nec';

    case ElectronicsEngineer = 'Electronics Engineer';

    case IndustrialEngineer = 'Industrial Engineer';

    case MechanicalEngineer = 'Mechanical Engineer';

    case ProductionorPlantEngineer = 'Production or Plant Engineer';

    case DivingInstructorOpenWater = 'Diving Instructor (Open Water)';

    case GymnasticsCoachorInstructor = 'Gymnastics Coach or Instructor';

    case HorseRidingCoachorInstructor = 'Horse Riding Coach or Instructor';

    case MiningEngineerexcludingPetroleum = 'Mining Engineer (excluding Petroleum)';

    case PetroleumEngineer = 'Petroleum Engineer';

    case SnowsportInstructor = 'Snowsport Instructor';

    case SwimmingCoachorInstructor = 'Swimming Coach or Instructor';

    case AeronauticalEngineer = 'Aeronautical Engineer';

    case TennisCoach = 'Tennis Coach';

    case AgriculturalEngineer = 'Agricultural Engineer';

    case BiomedicalEngineer = 'Biomedical Engineer';

    case EngineeringTechnologist = 'Engineering Technologist';

    case EnvironmentalEngineer = 'Environmental Engineer';

    case NavalArchitectAusMarineDesignerNZ = 'Naval Architect (Aus) Marine Designer (NZ)';

    case OtherSportsCoachorInstructor = 'Other Sports Coach or Instructor';

    case EngineeringProfessionalsnec = 'Engineering Professionals nec';

    case DogorHorseRacingOfficial = 'Dog or Horse Racing Official';

    case SportsDevelopmentOfficer = 'Sports Development Officer';

    case SportsUmpire = 'Sports Umpire';

    case OtherSportsOfficial = 'Other Sports Official';

    case AgriculturalConsultant = 'Agricultural Consultant';

    case AgriculturalScientist = 'Agricultural Scientist';

    case ForesterAusForestScientistNZ = 'Forester (Aus) Forest Scientist (NZ)';

    case Footballer = 'Footballer';

    case Golfer = 'Golfer';

    case Chemist = 'Chemist';

    case Jockey = 'Jockey';

    case FoodTechnologist = 'Food Technologist';

    case WineMaker = 'Wine Maker';

    case Lifeguard = 'Lifeguard';

    case Sportspersonsnec = 'Sportspersons nec';

    case ConservationOfficer = 'Conservation Officer';

    case EnvironmentalConsultant = 'Environmental Consultant';

    case EnvironmentalResearchScientist = 'Environmental Research Scientist';

    case ParkRanger = 'Park Ranger';

    case EnvironmentalScientistsnec = 'Environmental Scientists nec';

    case Geologist = 'Geologist';

    case Geophysicist = 'Geophysicist';

    case Hydrogeologist = 'Hydrogeologist';

    case LifeScientistGeneral = 'Life Scientist (General)';

    case Biochemist = 'Biochemist';

    case Biotechnologist = 'Biotechnologist';

    case Botanist = 'Botanist';

    case MarineBiologist = 'Marine Biologist';

    case Microbiologist = 'Microbiologist';

    case Zoologist = 'Zoologist';

    case ClayProductsMachineOperator = 'Clay Products Machine Operator';

    case LifeScientistsnec = 'Life Scientists nec';

    case MedicalLaboratoryScientist = 'Medical Laboratory Scientist';

    case ConcreteProductsMachineOperator = 'Concrete Products Machine Operator';

    case GlassProductionMachineOperator = 'Glass Production Machine Operator';

    case StoneProcessingMachineOperator = 'Stone Processing Machine Operator';

    case ClayConcreteGlassandStoneProcessingMachineOperatorsnec = 'Clay, Concrete, Glass and Stone Processing Machine Operators nec';

    case IndustrialSpraypainter = 'Industrial Spraypainter';

    case PaperProductsMachineOperator = 'Paper Products Machine Operator';

    case SawmillingOperator = 'Sawmilling Operator';

    case Conservator = 'Conservator';

    case OtherWoodProcessingMachineOperator = 'Other Wood Processing Machine Operator';

    case Metallurgist = 'Metallurgist';

    case PhotographicDeveloperandPrinter = 'Photographic Developer and Printer';

    case Meteorologist = 'Meteorologist';

    case PlasticCablemakingMachineOperator = 'Plastic Cablemaking Machine Operator';

    case Physicist = 'Physicist';

    case PlasticCompoundingandReclamationMachineOperator = 'Plastic Compounding and Reclamation Machine Operator';

    case PlasticsFabricatororWelder = 'Plastics Fabricator or Welder';

    case ExercisePhysiologist = 'Exercise Physiologist';

    case NaturalandPhysicalScienceProfessionalsnec = 'Natural and Physical Science Professionals nec';

    case PlasticsProductionMachineOperatorGeneral = 'Plastics Production Machine Operator (General)';

    case ReinforcedPlasticandCompositeProductionWorker = 'Reinforced Plastic and Composite Production Worker';

    case RubberProductionMachineOperator = 'Rubber Production Machine Operator';

    case PlasticsandRubberProductionMachineOperatorsnec = 'Plastics and Rubber Production Machine Operators nec';

    case SewingMachinist = 'Sewing Machinist';

    case EarlyChildhoodPrePrimarySchoolTeacher = 'Early Childhood (Pre-primary School) Teacher';

    case FootwearProductionMachineOperator = 'Footwear Production Machine Operator';

    case HideandSkinProcessingMachineOperator = 'Hide and Skin Processing Machine Operator';

    case KnittingMachineOperator = 'Knitting Machine Operator';

    case TextileDyeingandFinishingMachineOperator = 'Textile Dyeing and Finishing Machine Operator';

    case KaiakoKohangaReoMaoriLanguageNestTeacher = 'Kaiako Kohanga Reo (Maori Language Nest Teacher)';

    case WeavingMachineOperator = 'Weaving Machine Operator';

    case YarnCardingandSpinningMachineOperator = 'Yarn Carding and Spinning Machine Operator';

    case KaiakoKuraKaupapaMaoriMaoriMediumPrimarySchoolTeacher = 'Kaiako Kura Kaupapa Maori (Maori-medium Primary School Teacher)';

    case TextileandFootwearProductionMachineOperatorsnec = 'Textile and Footwear Production Machine Operators nec';

    case PouakoKuraKaupapaMaoriMaoriMediumPrimarySchoolSeniorTeacher = 'Pouako Kura Kaupapa Maori (Maori-medium Primary School Senior Teacher)';

    case ChemicalProductionMachineOperator = 'Chemical Production Machine Operator';

    case PrimarySchoolTeacher = 'Primary School Teacher';

    case MotionPictureProjectionist = 'Motion Picture Projectionist';

    case SandBlaster = 'Sand Blaster';

    case SterilisationTechnician = 'Sterilisation Technician';

    case MachineOperatorsnec = 'Machine Operators nec';

    case MiddleSchoolTeacherAusIntermediateSchoolTeacherNZ = 'Middle School Teacher (Aus) Intermediate School Teacher (NZ)';

    case ContractAdministrator = 'Contract Administrator';

    case CraneHoistorLiftOperator = 'Crane, Hoist or Lift Operator';

    case ProgramorProjectAdministrator = 'Program or Project Administrator';

    case SecondarySchoolTeacher = 'Secondary School Teacher';

    case Driller = 'Driller';

    case Miner = 'Miner';

    case ShotFirer = 'Shot Firer';

    case SpecialNeedsTeacher = 'Special Needs Teacher';

    case EngineeringProductionWorker = 'Engineering Production Worker';

    case TeacheroftheHearingImpaired = 'Teacher of the Hearing Impaired';

    case OfficeManager = 'Office Manager';

    case BoilerorEngineOperator = 'Boiler or Engine Operator';

    case TeacheroftheSightImpaired = 'Teacher of the Sight Impaired';

    case BulkMaterialsHandlingPlantOperator = 'Bulk Materials Handling Plant Operator';

    case CementProductionPlantOperator = 'Cement Production Plant Operator';

    case ConcreteBatchingPlantOperator = 'Concrete Batching Plant Operator';

    case HealthPracticeManager = 'Health Practice Manager';

    case ConcretePumpOperator = 'Concrete Pump Operator';

    case PaperandPulpMillOperator = 'Paper and Pulp Mill Operator';

    case SpecialEducationTeachersnec = 'Special Education Teachers nec';

    case PracticeManagersnec = 'Practice Managers nec';

    case RailwaySignalOperator = 'Railway Signal Operator';

    case TrainController = 'Train Controller';

    case WasteWaterorWaterPlantOperator = 'Waste Water or Water Plant Operator';

    case WeighbridgeOperator = 'Weighbridge Operator';

    case StationaryPlantOperatorsnec = 'Stationary Plant Operators nec';

    case PersonalAssistant = 'Personal Assistant';

    case Auctioneer = 'Auctioneer';

    case UniversityLecturer = 'University Lecturer';

    case StockandStationAgent = 'Stock and Station Agent';

    case SecretaryGeneral = 'Secretary (General)';

    case UniversityTutor = 'University Tutor';

    case InsuranceAgent = 'Insurance Agent';

    case LegalSecretary = 'Legal Secretary';

    case SalesRepresentativeBuildingandPlumbingSupplies = 'Sales Representative (Building and Plumbing Supplies)';

    case SalesRepresentativeBusinessServices = 'Sales Representative (Business Services)';

    case VocationalEducationTeacherAusPolytechnicTeacherNZ = 'Vocational Education Teacher (Aus) Polytechnic Teacher (NZ)';

    case SalesRepresentativeMotorVehiclePartsandAccessories = 'Sales Representative (Motor Vehicle Parts and Accessories)';

    case SalesRepresentativePersonalandHouseholdGoods = 'Sales Representative (Personal and Household Goods)';

    case SalesRepresentativesnec = 'Sales Representatives nec';

    case GeneralClerk = 'General Clerk';

    case EducationAdviser = 'Education Adviser';

    case EducationReviewer = 'Education Reviewer';

    case ArtTeacherPrivateTuition = 'Art Teacher (Private Tuition)';

    case DataEntryOperator = 'Data Entry Operator';

    case DanceTeacherPrivateTuition = 'Dance Teacher (Private Tuition)';

    case BusinessBroker = 'Business Broker';

    case MachineShorthandReporter = 'Machine Shorthand Reporter';

    case PropertyManager = 'Property Manager';

    case RealEstateAgencyPrincipalAusRealEstateAgencyLicenseeNZ = 'Real Estate Agency Principal (Aus) Real Estate Agency Licensee (NZ)';

    case DramaTeacherPrivateTuition = 'Drama Teacher (Private Tuition)';

    case WordProcessingOperator = 'Word Processing Operator';

    case RealEstateAgent = 'Real Estate Agent';

    case MusicTeacherPrivateTuition = 'Music Teacher (Private Tuition)';

    case RealEstateRepresentative = 'Real Estate Representative';

    case PrivateTutorsandTeachersnec = 'Private Tutors and Teachers nec';

    case CallorContactCentreTeamLeader = 'Call or Contact Centre Team Leader';

    case CallorContactCentreOperator = 'Call or Contact Centre Operator';

    case TeacherofEnglishtoSpeakersofOtherLanguages = 'Teacher of English to Speakers of Other Languages';

    case InformationOfficer = 'Information Officer';

    case Dietitian = 'Dietitian';

    case Nutritionist = 'Nutritionist';

    case MedicalDiagnosticRadiographer = 'Medical Diagnostic Radiographer';

    case MedicalRadiationTherapist = 'Medical Radiation Therapist';

    case ReceptionistGeneral = 'Receptionist (General)';

    case SalesAssistantGeneral = 'Sales Assistant (General)';

    case NuclearMedicineTechnologist = 'Nuclear Medicine Technologist';

    case AdmissionsClerk = 'Admissions Clerk';

    case Sonographer = 'Sonographer';

    case ICTSalesAssistant = 'ICT Sales Assistant';

    case MotorVehicleorCaravanSalesperson = 'Motor Vehicle or Caravan Salesperson';

    case HotelorMotelReceptionist = 'Hotel or Motel Receptionist';

    case MotorVehiclePartsInterpreterAusAutomotivePartsSalespersonNZ = 'Motor Vehicle Parts Interpreter (Aus) Automotive Parts Salesperson (NZ)';

    case EnvironmentalHealthOfficer = 'Environmental Health Officer';

    case MedicalReceptionist = 'Medical Receptionist';

    case OccupationalHealthandSafetyAdviser = 'Occupational Health and Safety Adviser';

    case PharmacySalesAssistant = 'Pharmacy Sales Assistant';

    case RetailSupervisor = 'Retail Supervisor';

    case Optometrist = 'Optometrist';

    case ServiceStationAttendant = 'Service Station Attendant';

    case Orthoptist = 'Orthoptist';

    case CashVanSalesperson = 'Cash Van Salesperson';

    case DoorToDoorSalesperson = 'Door-to-door Salesperson';

    case StreetVendor = 'Street Vendor';

    case HospitalPharmacist = 'Hospital Pharmacist';

    case IndustrialPharmacist = 'Industrial Pharmacist';

    case MaterialsRecycler = 'Materials Recycler';

    case RetailPharmacist = 'Retail Pharmacist';

    case RentalSalesperson = 'Rental Salesperson';

    case SalesAssistantsandSalespersonsnec = 'Sales Assistants and Salespersons nec';

    case AccountsClerk = 'Accounts Clerk';

    case CostClerk = 'Cost Clerk';

    case HealthPromotionOfficer = 'Health Promotion Officer';

    case OrthotistorProsthetist = 'Orthotist or Prosthetist';

    case CheckoutOperator = 'Checkout Operator';

    case Bookkeeper = 'Bookkeeper';

    case HealthDiagnosticandPromotionProfessionalsnec = 'Health Diagnostic and Promotion Professionals nec';

    case PayrollClerk = 'Payroll Clerk';

    case Chiropractor = 'Chiropractor';

    case OfficeCashier = 'Office Cashier';

    case Osteopath = 'Osteopath';

    case Acupuncturist = 'Acupuncturist';

    case Homoeopath = 'Homoeopath';

    case Naturopath = 'Naturopath';

    case BankWorker = 'Bank Worker';

    case TraditionalChineseMedicinePractitioner = 'Traditional Chinese Medicine Practitioner';

    case TraditionalMaoriHealthPractitioner = 'Traditional Maori Health Practitioner';

    case ComplementaryHealthTherapistsnec = 'Complementary Health Therapists nec';

    case CreditorLoansOfficerAusFinanceClerkNZ = 'Credit or Loans Officer (Aus) Finance Clerk (NZ)';

    case Model = 'Model';

    case SalesDemonstrator = 'Sales Demonstrator';

    case Bookmaker = 'Bookmaker';

    case RetailBuyer = 'Retail Buyer';

    case InsuranceConsultant = 'Insurance Consultant';

    case WoolBuyer = 'Wool Buyer';

    case MoneyMarketClerk = 'Money Market Clerk';

    case Telemarketer = 'Telemarketer';

    case StatisticalClerk = 'Statistical Clerk';

    case DentalSpecialist = 'Dental Specialist';

    case Dentist = 'Dentist';

    case TicketSeller = 'Ticket Seller';

    case TransportConductor = 'Transport Conductor';

    case VisualMerchandiser = 'Visual Merchandiser';

    case OccupationalTherapist = 'Occupational Therapist';

    case OtherSalesSupportWorker = 'Other Sales Support Worker';

    case Physiotherapist = 'Physiotherapist';

    case Podiatrist = 'Podiatrist';

    case Audiologist = 'Audiologist';

    case SpeechPathologistAusSpeechLanguageTherapistNZ = 'Speech Pathologist (Aus) Speech Language Therapist (NZ)';

    case GeneralPractitioner = 'General Practitioner';

    case ResidentMedicalOfficer = 'Resident Medical Officer';

    case BettingAgencyCounterClerk = 'Betting Agency Counter Clerk';

    case BookmakersClerk = 'Bookmaker\'s Clerk';

    case Anaesthetist = 'Anaesthetist';

    case TelephoneBettingClerk = 'Telephone Betting Clerk';

    case BettingClerksnec = 'Betting Clerks nec';

    case SpecialistPhysicianGeneralMedicine = 'Specialist Physician (General Medicine)';

    case Cardiologist = 'Cardiologist';

    case ClinicalHaematologist = 'Clinical Haematologist';

    case MedicalOncologist = 'Medical Oncologist';

    case Endocrinologist = 'Endocrinologist';

    case Gastroenterologist = 'Gastroenterologist';

    case IntensiveCareSpecialist = 'Intensive Care Specialist';

    case Neurologist = 'Neurologist';

    case Paediatrician = 'Paediatrician';

    case RenalMedicineSpecialist = 'Renal Medicine Specialist';

    case Rheumatologist = 'Rheumatologist';

    case ThoracicMedicineSpecialist = 'Thoracic Medicine Specialist';

    case SpecialistPhysiciansnec = 'Specialist Physicians nec';

    case Courier = 'Courier';

    case PostalDeliveryOfficer = 'Postal Delivery Officer';

    case Psychiatrist = 'Psychiatrist';

    case FilingorRegistryClerk = 'Filing or Registry Clerk';

    case MailClerk = 'Mail Clerk';

    case PostalSortingOfficer = 'Postal Sorting Officer';

    case SurgeonGeneral = 'Surgeon (General)';

    case CardiothoracicSurgeon = 'Cardiothoracic Surgeon';

    case Neurosurgeon = 'Neurosurgeon';

    case OrthopaedicSurgeon = 'Orthopaedic Surgeon';

    case Otorhinolaryngologist = 'Otorhinolaryngologist';

    case PaediatricSurgeon = 'Paediatric Surgeon';

    case PlasticandReconstructiveSurgeon = 'Plastic and Reconstructive Surgeon';

    case Urologist = 'Urologist';

    case VascularSurgeon = 'Vascular Surgeon';

    case Dermatologist = 'Dermatologist';

    case EmergencyMedicineSpecialist = 'Emergency Medicine Specialist';

    case ObstetricianandGynaecologist = 'Obstetrician and Gynaecologist';

    case Ophthalmologist = 'Ophthalmologist';

    case Pathologist = 'Pathologist';

    case DiagnosticandInterventionalRadiologist = 'Diagnostic and Interventional Radiologist';

    case RadiationOncologist = 'Radiation Oncologist';

    case MedicalPractitionersnec = 'Medical Practitioners nec';

    case Midwife = 'Midwife';

    case NurseEducator = 'Nurse Educator';

    case NurseResearcher = 'Nurse Researcher';

    case NurseManager = 'Nurse Manager';

    case NursePractitioner = 'Nurse Practitioner';

    case RegisteredNurseAgedCare = 'Registered Nurse (Aged Care)';

    case RegisteredNurseChildandFamilyHealth = 'Registered Nurse (Child and Family Health)';

    case RegisteredNurseCommunityHealth = 'Registered Nurse (Community Health)';

    case RegisteredNurseCriticalCareandEmergency = 'Registered Nurse (Critical Care and Emergency)';

    case RegisteredNurseDevelopmentalDisability = 'Registered Nurse (Developmental Disability)';

    case RegisteredNurseDisabilityandRehabilitation = 'Registered Nurse (Disability and Rehabilitation)';

    case RegisteredNurseMedical = 'Registered Nurse (Medical)';

    case RegisteredNurseMedicalPractice = 'Registered Nurse (Medical Practice)';

    case RegisteredNurseMentalHealth = 'Registered Nurse (Mental Health)';

    case RegisteredNursePerioperative = 'Registered Nurse (Perioperative)';

    case RegisteredNurseSurgical = 'Registered Nurse (Surgical)';

    case RegisteredNursePaediatrics = 'Registered Nurse (Paediatrics)';

    case RegisteredNursesnec = 'Registered Nurses nec';

    case ICTBusinessAnalyst = 'ICT Business Analyst';

    case SystemsAnalyst = 'Systems Analyst';

    case MultimediaSpecialist = 'Multimedia Specialist';

    case WebDeveloper = 'Web Developer';

    case AnalystProgrammer = 'Analyst Programmer';

    case DeveloperProgrammer = 'Developer Programmer';

    case SoftwareEngineer = 'Software Engineer';

    case SoftwareTester = 'Software Tester';

    case SoftwareandApplicationsProgrammersnec = 'Software and Applications Programmers nec';

    case DatabaseAdministrator = 'Database Administrator';

    case ICTSecuritySpecialist = 'ICT Security Specialist';

    case SystemsAdministrator = 'Systems Administrator';

    case ComputerNetworkandSystemsEngineer = 'Computer Network and Systems Engineer';

    case NetworkAdministrator = 'Network Administrator';

    case NetworkAnalyst = 'Network Analyst';

    case SurveyInterviewer = 'Survey Interviewer';

    case SwitchboardOperator = 'Switchboard Operator';

    case ClassifiedAdvertisingClerk = 'Classified Advertising Clerk';

    case MeterReader = 'Meter Reader';

    case ParkingInspector = 'Parking Inspector';

    case ClericalandOfficeSupportWorkersnec = 'Clerical and Office Support Workers nec';

    case ICTQualityAssuranceEngineer = 'ICT Quality Assurance Engineer';

    case ICTSupportEngineer = 'ICT Support Engineer';

    case ProductionClerk = 'Production Clerk';

    case ICTSystemsTestEngineer = 'ICT Systems Test Engineer';

    case ICTSupportandTestEngineersnec = 'ICT Support and Test Engineers nec';

    case PurchasingOfficer = 'Purchasing Officer';

    case StockClerk = 'Stock Clerk';

    case WarehouseAdministrator = 'Warehouse Administrator';

    case TelecommunicationsEngineer = 'Telecommunications Engineer';

    case OrderClerk = 'Order Clerk';

    case TelecommunicationsNetworkEngineer = 'Telecommunications Network Engineer';

    case DespatchingandReceivingClerk = 'Despatching and Receiving Clerk';

    case ImportExportClerk = 'Import-Export Clerk';

    case Conveyancer = 'Conveyancer';

    case LegalExecutive = 'Legal Executive';

    case ClerkofCourt = 'Clerk of Court';

    case CourtBailifforSheriffAusCourtCollectionsOfficerNZ = 'Court Bailiff or Sheriff (Aus) Court Collections Officer (NZ)';

    case CourtOrderlyAusCourtRegistryOfficerNZ = 'Court Orderly (Aus) Court Registry Officer (NZ)';

    case LawClerk = 'Law Clerk';

    case TrustOfficer = 'Trust Officer';

    case DebtCollector = 'Debt Collector';

    case Barrister = 'Barrister';

    case HumanResourceClerk = 'Human Resource Clerk';

    case Judge = 'Judge';

    case Magistrate = 'Magistrate';

    case CustomsOfficer = 'Customs Officer';

    case ImmigrationOfficer = 'Immigration Officer';

    case TribunalMember = 'Tribunal Member';

    case MotorVehicleLicenceExaminer = 'Motor Vehicle Licence Examiner';

    case IntellectualPropertyLawyer = 'Intellectual Property Lawyer';

    case NoxiousWeedsandPestInspector = 'Noxious Weeds and Pest Inspector';

    case SocialSecurityAssessor = 'Social Security Assessor';

    case JudicialandOtherLegalProfessionalsnec = 'Judicial and Other Legal Professionals nec';

    case TaxationInspector = 'Taxation Inspector';

    case TrainExaminer = 'Train Examiner';

    case TransportOperationsInspector = 'Transport Operations Inspector';

    case Solicitor = 'Solicitor';

    case WaterInspector = 'Water Inspector';

    case InspectorsandRegulatoryOfficersnec = 'Inspectors and Regulatory Officers nec';

    case InsuranceInvestigator = 'Insurance Investigator';

    case InsuranceLossAdjuster = 'Insurance Loss Adjuster';

    case InsuranceRiskSurveyor = 'Insurance Risk Surveyor';

    case CareersCounsellor = 'Careers Counsellor';

    case LibraryAssistant = 'Library Assistant';

    case FamilyandMarriageCounsellor = 'Family and Marriage Counsellor';

    case DrugandAlcoholCounsellor = 'Drug and Alcohol Counsellor';

    case RehabilitationCounsellor = 'Rehabilitation Counsellor';

    case ProductionAssistantFilmTelevisionRadioorStage = 'Production Assistant (Film, Television, Radio or Stage)';

    case StudentCounsellor = 'Student Counsellor';

    case ProofReader = 'Proof Reader';

    case Counsellorsnec = 'Counsellors nec';

    case RadioDespatcher = 'Radio Despatcher';

    case ClinicalCoder = 'Clinical Coder';

    case MinisterofReligion = 'Minister of Religion';

    case FacilitiesAdministrator = 'Facilities Administrator';

    case ClericalandAdministrativeWorkersnec = 'Clerical and Administrative Workers nec';

    case ClinicalPsychologist = 'Clinical Psychologist';

    case EducationalPsychologist = 'Educational Psychologist';

    case OrganisationalPsychologist = 'Organisational Psychologist';

    case Psychotherapist = 'Psychotherapist';

    case Psychologistsnec = 'Psychologists nec';

    case Historian = 'Historian';

    case Interpreter = 'Interpreter';

    case Translator = 'Translator';

    case Archaeologist = 'Archaeologist';

    case AgriculturalTechnician = 'Agricultural Technician';

    case SocialProfessionalsnec = 'Social Professionals nec';

    case AnaestheticTechnician = 'Anaesthetic Technician';

    case CardiacTechnician = 'Cardiac Technician';

    case MedicalLaboratoryTechnician = 'Medical Laboratory Technician';

    case OperatingTheatreTechnician = 'Operating Theatre Technician';

    case PharmacyTechnician = 'Pharmacy Technician';

    case SocialWorker = 'Social Worker';

    case PathologyCollectorAusPhlebotomistNZ = 'Pathology Collector (Aus) Phlebotomist (NZ)';

    case MedicalTechniciansnec = 'Medical Technicians nec';

    case CommunityArtsWorker = 'Community Arts Worker';

    case RecreationOfficerAusRecreationCoordinatorNZ = 'Recreation Officer (Aus) Recreation Coordinator (NZ)';

    case FisheriesOfficer = 'Fisheries Officer';

    case WelfareWorker = 'Welfare Worker';

    case MeatInspector = 'Meat Inspector';

    case QuarantineOfficer = 'Quarantine Officer';

    case PrimaryProductsInspectorsnec = 'Primary Products Inspectors nec';

    case ChemistryTechnician = 'Chemistry Technician';

    case EarthScienceTechnician = 'Earth Science Technician';

    case LifeScienceTechnician = 'Life Science Technician';

    case SchoolLaboratoryTechnician = 'School Laboratory Technician';

    case Hairdresser = 'Hairdresser';

    case Hydrographer = 'Hydrographer';

    case ScienceTechniciansnec = 'Science Technicians nec';

    case PrintFinisher = 'Print Finisher';

    case ScreenPrinter = 'Screen Printer';

    case GraphicPrePressTradesWorker = 'Graphic Pre-press Trades Worker';

    case ArchitecturalDraftsperson = 'Architectural Draftsperson';

    case PrintingMachinist = 'Printing Machinist';

    case BuildingAssociate = 'Building Associate';

    case SmallOffsetPrinter = 'Small Offset Printer';

    case BuildingInspector = 'Building Inspector';

    case ConstructionEstimator = 'Construction Estimator';

    case PlumbingInspector = 'Plumbing Inspector';

    case SurveyingorSpatialScienceTechnician = 'Surveying or Spatial Science Technician';

    case ArchitecturalBuildingandSurveyingTechniciansnec = 'Architectural, Building and Surveying Technicians nec';

    case CanvasGoodsFabricator = 'Canvas Goods Fabricator';

    case LeatherGoodsMaker = 'Leather Goods Maker';

    case CivilEngineeringDraftsperson = 'Civil Engineering Draftsperson';

    case SailMaker = 'Sail Maker';

    case CivilEngineeringTechnician = 'Civil Engineering Technician';

    case Shoemaker = 'Shoemaker';

    case ElectricalEngineeringDraftsperson = 'Electrical Engineering Draftsperson';

    case ApparelCutter = 'Apparel Cutter';

    case ElectricalEngineeringTechnician = 'Electrical Engineering Technician';

    case ClothingPatternmaker = 'Clothing Patternmaker';

    case DressmakerorTailor = 'Dressmaker or Tailor';

    case ClothingTradesWorkersnec = 'Clothing Trades Workers nec';

    case ElectronicEngineeringDraftsperson = 'Electronic Engineering Draftsperson';

    case ElectronicEngineeringTechnician = 'Electronic Engineering Technician';

    case Upholsterer = 'Upholsterer';

    case MechanicalEngineeringDraftsperson = 'Mechanical Engineering Draftsperson';

    case MechanicalEngineeringTechnician = 'Mechanical Engineering Technician';

    case SafetyInspector = 'Safety Inspector';

    case Cabinetmaker = 'Cabinetmaker';

    case MaintenancePlanner = 'Maintenance Planner';

    case FurnitureFinisher = 'Furniture Finisher';

    case MetallurgicalorMaterialsTechnician = 'Metallurgical or Materials Technician';

    case PictureFramer = 'Picture Framer';

    case MineDeputy = 'Mine Deputy';

    case WoodMachinist = 'Wood Machinist';

    case BuildingandEngineeringTechniciansnec = 'Building and Engineering Technicians nec';

    case WoodTurner = 'Wood Turner';

    case WoodMachinistsandOtherWoodTradesWorkersnec = 'Wood Machinists and Other Wood Trades Workers nec';

    case HardwareTechnician = 'Hardware Technician';

    case ICTCustomerSupportOfficer = 'ICT Customer Support Officer';

    case BoatBuilderandRepairer = 'Boat Builder and Repairer';

    case WebAdministrator = 'Web Administrator';

    case Shipwright = 'Shipwright';

    case ICTSupportTechniciansnec = 'ICT Support Technicians nec';

    case ChemicalPlantOperator = 'Chemical Plant Operator';

    case RadiocommunicationsTechnician = 'Radiocommunications Technician';

    case GasorPetroleumOperator = 'Gas or Petroleum Operator';

    case TelecommunicationsFieldEngineer = 'Telecommunications Field Engineer';

    case PowerGenerationPlantOperator = 'Power Generation Plant Operator';

    case TelecommunicationsNetworkPlanner = 'Telecommunications Network Planner';

    case GalleryorMuseumTechnician = 'Gallery or Museum Technician';

    case TelecommunicationsTechnicalOfficerorTechnologist = 'Telecommunications Technical Officer or Technologist';

    case LibraryTechnician = 'Library Technician';

    case Jeweller = 'Jeweller';

    case BroadcastTransmitterOperator = 'Broadcast Transmitter Operator';

    case AutomotiveElectrician = 'Automotive Electrician';

    case CameraOperatorFilmTelevisionorVideo = 'Camera Operator (Film, Television or Video)';

    case LightTechnician = 'Light Technician';

    case MakeUpArtist = 'Make Up Artist';

    case MusicalInstrumentMakerorRepairer = 'Musical Instrument Maker or Repairer';

    case SoundTechnician = 'Sound Technician';

    case TelevisionEquipmentOperator = 'Television Equipment Operator';

    case PerformingArtsTechniciansnec = 'Performing Arts Technicians nec';

    case MotorMechanicGeneral = 'Motor Mechanic (General)';

    case DieselMotorMechanic = 'Diesel Motor Mechanic';

    case Signwriter = 'Signwriter';

    case MotorcycleMechanic = 'Motorcycle Mechanic';

    case SmallEngineMechanic = 'Small Engine Mechanic';

    case Diver = 'Diver';

    case InteriorDecorator = 'Interior Decorator';

    case OpticalDispenserAusDispensingOpticianNZ = 'Optical Dispenser (Aus) Dispensing Optician (NZ)';

    case Blacksmith = 'Blacksmith';

    case OpticalMechanic = 'Optical Mechanic';

    case Electroplater = 'Electroplater';

    case PhotographersAssistant = 'Photographer\'s Assistant';

    case PlasticsTechnician = 'Plastics Technician';

    case Farrier = 'Farrier';

    case WoolClasser = 'Wool Classer';

    case MetalCastingTradesWorker = 'Metal Casting Trades Worker';

    case FireProtectionEquipmentTechnician = 'Fire Protection Equipment Technician';

    case MetalPolisher = 'Metal Polisher';

    case TechniciansandTradesWorkersnec = 'Technicians and Trades Workers nec';

    case SheetmetalTradesWorker = 'Sheetmetal Trades Worker';

    case MetalFabricator = 'Metal Fabricator';

    case PressureWelder = 'Pressure Welder';

    case WelderFirstClassAusWelderNZ = 'Welder (First Class) (Aus) Welder (NZ)';

    case DogHandlerorTrainer = 'Dog Handler or Trainer';

    case HorseTrainer = 'Horse Trainer';

    case AircraftMaintenanceEngineerAvionics = 'Aircraft Maintenance Engineer (Avionics)';

    case PetGroomer = 'Pet Groomer';

    case AircraftMaintenanceEngineerMechanical = 'Aircraft Maintenance Engineer (Mechanical)';

    case Zookeeper = 'Zookeeper';

    case AircraftMaintenanceEngineerStructures = 'Aircraft Maintenance Engineer (Structures)';

    case KennelHand = 'Kennel Hand';

    case AnimalAttendantsandTrainersnec = 'Animal Attendants and Trainers nec';

    case FitterGeneral = 'Fitter (General)';

    case Shearer = 'Shearer';

    case FitterandTurner = 'Fitter and Turner';

    case FitterWelder = 'Fitter-Welder';

    case VeterinaryNurse = 'Veterinary Nurse';

    case MetalMachinistFirstClass = 'Metal Machinist (First Class)';

    case TextileClothingandFootwearMechanic = 'Textile, Clothing and Footwear Mechanic';

    case MetalFittersandMachinistsnec = 'Metal Fitters and Machinists nec';

    case Engraver = 'Engraver';

    case Gunsmith = 'Gunsmith';

    case Locksmith = 'Locksmith';

    case Florist = 'Florist';

    case PrecisionInstrumentMakerandRepairer = 'Precision Instrument Maker and Repairer';

    case SawMakerandRepairer = 'Saw Maker and Repairer';

    case WatchandClockMakerandRepairer = 'Watch and Clock Maker and Repairer';

    case GardenerGeneral = 'Gardener (General)';

    case EngineeringPatternmaker = 'Engineering Patternmaker';

    case Arborist = 'Arborist';

    case Toolmaker = 'Toolmaker';

    case LandscapeGardener = 'Landscape Gardener';

    case Greenkeeper = 'Greenkeeper';

    case Panelbeater = 'Panelbeater';

    case Nurseryperson = 'Nurseryperson';

    case VehicleBodyBuilder = 'Vehicle Body Builder';

    case VehicleTrimmer = 'Vehicle Trimmer';

    case VehiclePainter = 'Vehicle Painter';

    case Baker = 'Baker';

    case Pastrycook = 'Pastrycook';

    case Bricklayer = 'Bricklayer';

    case ButcherorSmallgoodsMaker = 'Butcher or Smallgoods Maker';

    case Stonemason = 'Stonemason';

    case CarpenterandJoiner = 'Carpenter and Joiner';

    case Chef = 'Chef';

    case Carpenter = 'Carpenter';

    case Joiner = 'Joiner';

    case Cook = 'Cook';

    case FloorFinisher = 'Floor Finisher';

    case PaintingTradesWorker = 'Painting Trades Worker';

    case ElectricianGeneral = 'Electrician (General)';

    case ElectricianSpecialClass = 'Electrician (Special Class)';

    case Glazier = 'Glazier';

    case LiftMechanic = 'Lift Mechanic';

    case FibrousPlasterer = 'Fibrous Plasterer';

    case SolidPlasterer = 'Solid Plasterer';

    case AirconditioningandRefrigerationMechanic = 'Airconditioning and Refrigeration Mechanic';

    case RoofTiler = 'Roof Tiler';

    case ElectricalLinesworkerAusElectricalLineMechanicNZ = 'Electrical Linesworker (Aus) Electrical Line Mechanic (NZ)';

    case WallandFloorTiler = 'Wall and Floor Tiler';

    case TechnicalCableJointer = 'Technical Cable Jointer';

    case PlumberGeneral = 'Plumber (General)';

    case BusinessMachineMechanic = 'Business Machine Mechanic';

    case AirconditioningandMechanicalServicesPlumber = 'Airconditioning and Mechanical Services Plumber';

    case CommunicationsOperator = 'Communications Operator';

    case DrainerAusDrainlayerNZ = 'Drainer (Aus) Drainlayer (NZ)';

    case ElectronicEquipmentTradesWorker = 'Electronic Equipment Trades Worker';

    case Gasfitter = 'Gasfitter';

    case ElectronicInstrumentTradesWorkerGeneral = 'Electronic Instrument Trades Worker (General)';

    case RoofPlumber = 'Roof Plumber';

    case ElectronicInstrumentTradesWorkerSpecialClass = 'Electronic Instrument Trades Worker (Special Class)';

    case CablerDataandTelecommunications = 'Cabler (Data and Telecommunications)';

    case TelecommunicationsCableJointer = 'Telecommunications Cable Jointer';

    case TelecommunicationsLinesworkerAusTelecommunicationsLineMechanicNZ = 'Telecommunications Linesworker (Aus) Telecommunications Line Mechanic (NZ)';

    case TelecommunicationsTechnician = 'Telecommunications Technician';

    case AgriculturalandHorticulturalMobilePlantOperator = 'Agricultural and Horticultural Mobile Plant Operator';

    case LoggingPlantOperator = 'Logging Plant Operator';

    case EarthmovingPlantOperatorGeneral = 'Earthmoving Plant Operator (General)';

    case BackhoeOperator = 'Backhoe Operator';

    case BulldozerOperator = 'Bulldozer Operator';

    case ExcavatorOperator = 'Excavator Operator';

    case GraderOperator = 'Grader Operator';

    case LoaderOperator = 'Loader Operator';

    case ForkliftDriver = 'Forklift Driver';

    case AircraftBaggageHandlerandAirlineGroundCrew = 'Aircraft Baggage Handler and Airline Ground Crew';

    case Linemarker = 'Linemarker';

    case PavingPlantOperator = 'Paving Plant Operator';

    case RailwayTrackPlantOperator = 'Railway Track Plant Operator';

    case RoadRollerOperator = 'Road Roller Operator';

    case StreetsweeperOperator = 'Streetsweeper Operator';

    case MobilePlantOperatorsnec = 'Mobile Plant Operators nec';

    case Chauffeur = 'Chauffeur';

    case TaxiDriver = 'Taxi Driver';

    case AutomobileDriversnec = 'Automobile Drivers nec';

    case BusDriver = 'Bus Driver';

    case CharterandTourBusDriver = 'Charter and Tour Bus Driver';

    case PassengerCoachDriver = 'Passenger Coach Driver';

    case TrainDriver = 'Train Driver';

    case TramDriver = 'Tram Driver';

    case DeliveryDriver = 'Delivery Driver';

    case TruckDriverGeneral = 'Truck Driver (General)';

    case AircraftRefueller = 'Aircraft Refueller';

    case FurnitureRemovalist = 'Furniture Removalist';

    case TankerDriver = 'Tanker Driver';

    case TowTruckDriver = 'Tow Truck Driver';

    case Storeperson = 'Storeperson';
}
