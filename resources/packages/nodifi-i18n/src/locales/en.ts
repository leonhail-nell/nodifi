import {
  BankStatementsEnumsRequestType,
  DocumentCollectionEnumsDocumentType,
  EnablementQuotesEnumsClientRecommendationReason,
  EnumsApplicationsApplicationFormType,
  EnumsApplicationsIntroducerType,
  EnumsApplicationsListStatus,
  EnumsApplicationsProductType,
  EnumsCommercialLendingDebtServicingMethod,
  EnumsCommercialLendingFacilityType,
  EnumsCrm,
  EnumsKind,
  EnumsReferralType,
  EquifaxEnumsCollateralClass,
  NodifiBrokerBibleEnumsApplicationType,
  NodifiEnumApplicantType,
  NodifiEnumKindsAsset,
  NodifiEnumKindsBusiness,
  NodifiEnumKindsExpense,
  NodifiEnumKindsIncome,
  NodifiEnumKindsLiability,
  NodifiEnumKindsPart,
  NodifiEnumKindsPurchase,
  NodifiEnumKindsReference,
  NodifiEnumValuesAppLoanType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesEmploymentJobStatus,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesIncomeSituation,
  NodifiEnumValuesPaymentTerm,
} from "@nodifi/types";

import { country } from "../constants/countries";
import { state } from "../constants/states";

export default {
  http: {
    error: {
      unspecific: "An error occurred",
      "400": "Bad Request",
      "401": "Unauthorized",
      "403": "Forbidden",
      "404": "Not Found",
      "405": "Method Not Allowed",
      "406": "Not Acceptable",
      "408": "Request Timeout",
      "409": "Conflict",
      "410": "Gone",
      "418": "I'm a teapot",
      "422": "Unprocessable Entity",
      "429": "Too Many Requests",
      "500": "Internal Server Error",
      "501": "Not Implemented",
      "502": "Bad Gateway",
      "503": "Service Unavailable",
      "504": "Gateway Timeout",
    },
  },
  kinds: {
    [NodifiEnumKindsBusiness.Company]: "Company",
    [NodifiEnumKindsBusiness.Partnership]: "Partnership",
    [NodifiEnumKindsBusiness.Trust]: "Trust",
    [NodifiEnumKindsExpense.LivingWithParents]: "Living With Parents",
    [NodifiEnumKindsExpense.EmployerProvided]: "Employer Provided",
    [NodifiEnumKindsExpense.Boarder]: "Boarder",
    [NodifiEnumKindsExpense.RenterAgent]: "Renter - Agent",
    [NodifiEnumKindsExpense.RenterPrivate]: "Renter - Private",
    [NodifiEnumKindsPart.Applicant]: "Applicant",
    [NodifiEnumKindsPart.BeneficialOwner]: "Beneficial Owner",
    [NodifiEnumKindsPart.Director]: "Director",
    [NodifiEnumKindsPart.Guarantor]: "Guarantor",
    [NodifiEnumKindsPart.NonBorrowingSpouse]: "Non Borrowing Spouse",
    [NodifiEnumKindsPart.Partner]: "Partner",
    [NodifiEnumKindsPart.Trustee]: "Trustee",
    [NodifiEnumKindsPart.SpecialPurposeVehicle]: "Entity",
    [NodifiEnumValuesEmploymentJobStatus.FullTime]: "Full-Time",
    [NodifiEnumValuesEmploymentJobStatus.PartTime]: "Part-Time",
    [NodifiEnumValuesEmploymentJobStatus.Casual]: "Casual",
    [NodifiEnumValuesEmploymentJobStatus.Contract]: "Contract",
    [NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader]:
      "Self-Employed - Sole-Trader",
    [NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany]:
      "Self-Employed - Company",
    [NodifiEnumValuesEmploymentJobStatus.SelfEmployedOther]:
      "Self-Employed - Other",
    [NodifiEnumKindsIncome.AgePension]: "Age Pension",
    [NodifiEnumKindsIncome.CarerAllowance]: "Carer Allowance",
    [NodifiEnumKindsIncome.ChildCareBenefit]: "Child Care Benefit",
    [NodifiEnumKindsIncome.DefenceServicePension]: "Defence Service Pension",
    [NodifiEnumKindsIncome.DisabilitySupportPension]:
      "Disability Support Pension",
    [NodifiEnumKindsIncome.FamilyAllowance]: "Family Allowance",
    [NodifiEnumKindsIncome.FamilyTaxBenefit]: "Family Tax Benefit",
    [NodifiEnumKindsIncome.Newstart]: "Newstart",
    [NodifiEnumKindsIncome.OtherBenefits]: "Other Benefits",
    [NodifiEnumKindsIncome.ParentingPayments]: "Parenting Payments",
    [NodifiEnumKindsIncome.WidowsAllowance]: "Widows Allowance",
    [NodifiEnumKindsIncome.YouthAllowance]: "Youth Allowance",
    [NodifiEnumKindsIncome.ChildSupport]: "Child Support",
    [NodifiEnumKindsIncome.CompanyDirector]: "Company Director",
    [NodifiEnumKindsIncome.InvestmentIncome]: "Investment Income",
    [NodifiEnumKindsIncome.Dividends]: "Dividends",
    [NodifiEnumKindsIncome.OtherInvestment]: "Other Investment",
    [NodifiEnumKindsIncome.PrivatePension]: "Private Pension",
    [NodifiEnumKindsIncome.RentalIncome]: "Rental Income",
    [NodifiEnumKindsIncome.Superannuation]: "Superannuation",
    [NodifiEnumKindsIncome.NoIncome]: "No Income",
    [NodifiEnumKindsIncome.OtherIncome]: "Other Income",
    [NodifiEnumKindsIncome.IncomeProtectionPayment]:
      "Income Protection Payment",
    [NodifiEnumKindsIncome.WorkersCompensation]: "Workers Compensation",
    [NodifiEnumKindsIncome.PAYGEmployment]: "PAYG Employment",
    [NodifiEnumKindsIncome.SelfEmployed]: "Self Employed",
    [NodifiEnumKindsIncome.BusinessIncome]: "Business Income",
    [NodifiEnumKindsReference.Accountant]: "Accountant",
    [NodifiEnumKindsReference.Business]: "Business",
    [NodifiEnumKindsReference.Landlord]: "Landlord",
    [NodifiEnumKindsReference.Personal]: "Personal",
    [NodifiEnumKindsAsset.Asset]: "Asset",
    [NodifiEnumKindsAsset.CashInBank]: "Cash In Bank",
    [NodifiEnumKindsAsset.BusinessAccount]: "Business Account",
    [NodifiEnumKindsAsset.PersonalAccount]: "Personal Account",
    [NodifiEnumKindsAsset.TermDeposit]: "Term Deposit",
    [NodifiEnumKindsAsset.HomeContents]: "Home Contents",
    [NodifiEnumKindsAsset.OtherInvestment]: "Other Investment",
    [NodifiEnumKindsAsset.BusinessEquity]: "Business Equity",
    [NodifiEnumKindsAsset.GoodwillOfBusiness]: "Goodwill Of Business",
    [NodifiEnumKindsAsset.ManagedFunds]: "Managed Funds",
    [NodifiEnumKindsAsset.Shares]: "Shares",
    [NodifiEnumKindsAsset.Superannuation]: "Superannuation",
    [NodifiEnumKindsAsset.PropertyInvestment]: "Property Investment",
    [NodifiEnumKindsAsset.InvestmentProperty]: "Investment Property",
    [NodifiEnumKindsAsset.PropertyOwnerOccupied]: "Property - Owner Occupied",
    [NodifiEnumKindsAsset.OwnerOccupied]: "Owner Occupied",
    [NodifiEnumKindsAsset.StockEquipment]: "Stock and Equipment",
    [NodifiEnumKindsAsset.Equipment]: "Equipment",
    [NodifiEnumKindsAsset.IndustrialPlantLathesEtc]:
      "Industrial Plant Lathes Etc",
    [NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc]:
      "Material Handling Fork Lifts Etc",
    [NodifiEnumKindsAsset.MedicalEquipment]: "Medical Equipment",
    [NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc]:
      "Office Equipment Copiers Etc",
    [NodifiEnumKindsAsset.ComputerHardware]: "Computer Hardware",
    [NodifiEnumKindsAsset.POSSystems]: "POS Systems",
    [NodifiEnumKindsAsset.SolarEquipment]: "Solar Equipment",
    [NodifiEnumKindsAsset.OtherNotListed]: "Other Not Listed",
    [NodifiEnumKindsAsset.Machinery]: "Machinery",
    [NodifiEnumKindsAsset.AgriculturalMachinery]: "Agricultural Machinery",
    [NodifiEnumKindsAsset.YellowGoods]: "Yellow Goods",
    [NodifiEnumKindsAsset.Stock]: "Stock",
    [NodifiEnumKindsAsset.ToolsOfTrade]: "Tools Of Trade",
    [NodifiEnumKindsAsset.VehicleMotor]: "Vehicle - Motor",
    [NodifiEnumKindsAsset.MotorVehicle]: "Motor Vehicle",
    [NodifiEnumKindsAsset.VehicleOther]: "Vehicle Other",
    [NodifiEnumKindsAsset.Boat]: "Boat",
    [NodifiEnumKindsAsset.CamperTrailer]: "Camper Trailer",
    [NodifiEnumKindsAsset.Caravan]: "Caravan",
    [NodifiEnumKindsAsset.HeavyVehicles]: "Heavy Vehicles",
    [NodifiEnumKindsAsset.PrimeMover]: "Prime Mover",
    [NodifiEnumKindsAsset.RigidTruck45t]: "Rigid Truck 45t",
    [NodifiEnumKindsAsset.TrailerTruck]: "Trailer Truck",
    [NodifiEnumKindsAsset.Bus]: "Bus",
    [NodifiEnumKindsAsset.Crane]: "Crane",
    [NodifiEnumKindsAsset.MotorBike]: "Motor Bike",
    [NodifiEnumKindsAsset.OtherVehicle]: "Other Vehicle",
    [NodifiEnumKindsAsset.Jetski]: "Jetski",
    [NodifiEnumKindsAsset.MotorHome]: "Motor Home",
    [NodifiEnumKindsAsset.LightTrailer]: "Light Trailer",
    [NodifiEnumKindsAsset.HorseFloat]: "Horse Float",
    [NodifiEnumKindsLiability.Liability]: "Liability",
    [NodifiEnumKindsLiability.CardsCredit]: "Cards & Credit",
    [NodifiEnumKindsLiability.CreditCard]: "Credit Card",
    [NodifiEnumKindsLiability.FuelCard]: "Fuel Card",
    [NodifiEnumKindsLiability.LineOfCreditUnsecured]:
      "Unsecured Line of Credit",
    [NodifiEnumKindsLiability.Overdraft]: "Overdraft",
    [NodifiEnumKindsLiability.StoreCard]: "Store Card",
    [NodifiEnumKindsLiability.LoanAsset]: "Asset Loan",
    [NodifiEnumKindsLiability.CarLoan]: "Car Loan",
    [NodifiEnumKindsLiability.NovatedLease]: "Novated Lease",
    [NodifiEnumKindsLiability.OtherAssetLoan]: "Other Asset Loan",
    [NodifiEnumKindsLiability.LoanOther]: "Other Loan",
    [NodifiEnumKindsLiability.InterestFreeNoncard]:
      "Interest-Free Non-card Loan",
    [NodifiEnumKindsLiability.LoanAsGuarantor]: "Loan as Guarantor",
    [NodifiEnumKindsLiability.OtherLoan]: "Other Loan",
    [NodifiEnumKindsLiability.PayDayLoan]: "Payday Loan",
    [NodifiEnumKindsLiability.UnsecuredPersonalLoan]: "Unsecured Personal Loan",
    [NodifiEnumKindsLiability.LoanRealEstate]: "Real Estate Loan",
    [NodifiEnumKindsLiability.MortgageInvestment]: "Mortgage - Investment",
    [NodifiEnumKindsLiability.LineOfCreditSecured]: "Line Of Credit - Secured",
    [NodifiEnumKindsLiability.MortgageOwnerOccupied]: "Owner-Occupied Mortgage",
    [NodifiEnumKindsLiability.OtherLiability]: "Other Liability",
    [NodifiEnumKindsLiability.HECSHELP]: "HECS-HELP",
    [NodifiEnumKindsLiability.OutstandingTaxation]: "Outstanding Taxation",
    [NodifiEnumKindsLiability.BuyNowPayLater]: "Buy Now Pay Later",
    [NodifiEnumKindsPurchase.MotorVehicle]: "Motor Vehicle",
    [NodifiEnumKindsPurchase.LeisureGoods]: "Leisure Goods",
    [NodifiEnumKindsPurchase.BoatMoared]: "Moored Boat",
    [NodifiEnumKindsPurchase.BoatTrailered]: "Trailered Boat",
    [NodifiEnumKindsPurchase.Jetski]: "Jetski",
    [NodifiEnumKindsPurchase.CamperTrailer]: "Camper Trailer",
    [NodifiEnumKindsPurchase.HorseFloat]: "Horse Float",
    [NodifiEnumKindsPurchase.LightTrailer]: "Light Trailer",
    [NodifiEnumKindsPurchase.Caravan]: "Caravan",
    [NodifiEnumKindsPurchase.MotorbikeRoadRegistered]:
      "Motorbike (Road Registered)",
    [NodifiEnumKindsPurchase.Motorhome]: "Motor Home",
    [NodifiEnumKindsPurchase.TrailBikeUnregistered]:
      "Trail Bike (Unregistered)",
    [NodifiEnumKindsPurchase.MarineEngine]: "Marine Engine",
    [NodifiEnumKindsPurchase.AgriculturalMachinery]: "Agricultural Machinery",
    [NodifiEnumKindsPurchase.HeavyVehicles]: "Heavy Vehicles",
    [NodifiEnumKindsPurchase.Bus]: "Bus",
    [NodifiEnumKindsPurchase.PrimeMover]: "Prime Mover",
    [NodifiEnumKindsPurchase.TrailerTruck]: "Trailer (Truck)",
    [NodifiEnumKindsPurchase.Crane]: "Crane",
    [NodifiEnumKindsPurchase.RigidTruck45t]: "Rigid Truck (>4.5t)",
    [NodifiEnumKindsPurchase.YellowGoods]: "Yellow Goods",
    [NodifiEnumKindsPurchase.OtherEquipment]: "Other Equipment",
    [NodifiEnumKindsPurchase.ComputerHardware]: "Computer Hardware",
    [NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc]:
      "Material Handling (Fork Lifts Etc)",
    [NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc]: "Office Equipment",
    [NodifiEnumKindsPurchase.POSSystems]: "POS Systems",
    [NodifiEnumKindsPurchase.IndustrialPlantLathesEtc]:
      "Industrial Plant (Lathes Etc)",
    [NodifiEnumKindsPurchase.MedicalEquipment]: "Medical Equipment",
    [NodifiEnumKindsPurchase.SolarEquipment]: "Solar Equipment",
    [NodifiEnumKindsPurchase.OtherNotListed]: "Other (Not Listed)",
    [NodifiEnumKindsPurchase.Insurance]: "Insurance",
    [NodifiEnumKindsPurchase.Warranty]: "Warranty",
    [NodifiEnumKindsPurchase.RealEstateEstablished]: "Real Estate",
    [NodifiEnumKindsPurchase.CommercialInvestment]:
      "Real Estate - Commercial Investment",
  },
  fields: {
    date: {
      over18: "Must be over 18 years old",
      future: "Must be a date in the future",
      past: "Must be a date in the past",
      invalid: "Date is not valid",
      after: "Date must be after {{date}}",
    },
    maskedNumber: {
      medicare: "Medicare number must be 10 digits",
      abn: "ABN number must be 11 digits",
      acn: "ACN number must be 9 digits",
    },
    string: {
      required: "Required",
      phone: "Invalid phone number",
      mobileNumber: "Invalid mobile number",
      bsb: "BSB must be valid",
      accountNumber: "Account Number must be valid",
      abn: "ABN number can not be validated",
      acn: "ACN number can not be validated",
      max: "{{field}} must be at most {{max}} characters",
    },
    number: {
      greaterThanZero: "{{field}} must be greater than 0",
      notEqualToZero: "{{field}} can not be 0",
    },
    file: {
      maxSize: "File size must be less than {{maxSize}}",
      imageType: "File must be a valid image type",
    },
    common: {
      required: "{{field}} is required",
      alreadySelected: "{{field}} is already selected",
      maximumSelected: "Can only select a maximum of {{max}} options",
      invalidFormat: "Invalid {{field}} format",
    },
    colourPicker: {
      invalidHex: "Invalid hex colour format",
    },
    logoUpload: {
      helpText:
        "Supported file types: {{fileTypes}}. Maximum file size: {{fileSize}}.",
    },
  },
  notification: {
    error: {
      create: "Failed to create {{resource}}",
      update: "Failed to update {{resource}}",
      delete: "Failed to delete {{resource}}",
    },
  },
  amortisationCalculator: {
    serverError:
      "There was an error calculating the result. Please change your configuration and re-calculate.",
    validationError:
      "There are errors with the configuration, please check the fields.",
    purchaseAmountLabel: {
      [EnumsApplicationsProductType.LeaseNovatedLease]:
        "Cost of Goods (Subject to GST)",
      [EnumsApplicationsProductType.InsurancePremiumFunding]:
        "Cost of Goods Inc GST",
      [EnumsApplicationsProductType.BusinessFunding]: "Cost of Goods Inc GST",
      [EnumsApplicationsProductType.ChattelMortgageSSA]:
        "Cost of Goods Inc GST",
      [EnumsApplicationsProductType.RentalOperatingLease]:
        "Cost of Goods Inc GST",
      [EnumsApplicationsProductType.ConsumerLoan]: "Cost of Goods Inc GST",
      [EnumsApplicationsProductType.PersonalLoan]: "Cost of Goods Inc GST",
      [EnumsApplicationsProductType.InvestmentCommercialProperty]:
        "Cost of Goods Inc GST",
    },
    regularRepaymentLabel: {
      [EnumsApplicationsProductType.RentalOperatingLease]:
        "Regular Repayment (Ex GST & AKF)",
      [EnumsApplicationsProductType.InsurancePremiumFunding]:
        "Regular Repayment (Ex AKF)",
      [EnumsApplicationsProductType.BusinessFunding]:
        "Regular Repayment (Ex AKF)",
      [EnumsApplicationsProductType.ChattelMortgageSSA]:
        "Regular Repayment (Ex AKF)",
      [EnumsApplicationsProductType.LeaseNovatedLease]:
        "Regular Repayment (Ex AKF)",
      [EnumsApplicationsProductType.ConsumerLoan]: "Regular Repayment (Ex AKF)",
      [EnumsApplicationsProductType.PersonalLoan]: "Regular Repayment (Ex AKF)",
      [EnumsApplicationsProductType.InvestmentCommercialProperty]:
        "Regular Repayment (Ex AKF)",
    },
    wholesaleRateLabel: {
      [EnumsApplicationsProductType.LeaseNovatedLease]: "Wholesale Rate",
      [EnumsApplicationsProductType.InsurancePremiumFunding]: "Wholesale Rate",
      [EnumsApplicationsProductType.BusinessFunding]: "Wholesale Rate",
      [EnumsApplicationsProductType.ChattelMortgageSSA]: "Wholesale Rate",
      [EnumsApplicationsProductType.RentalOperatingLease]: "Wholesale Rate",
      [EnumsApplicationsProductType.ConsumerLoan]: "Customer Rate",
      [EnumsApplicationsProductType.PersonalLoan]: "Customer Rate",
      [EnumsApplicationsProductType.InvestmentCommercialProperty]:
        "Wholesale Rate",
    },
  },
  applicantType: {
    [NodifiEnumApplicantType.Person]: "Individual",
    [NodifiEnumApplicantType.Business]: "Business",
  },
  appLoanType: {
    [NodifiEnumValuesAppLoanType.ConsumerAsset]: "Asset Finance",
    [NodifiEnumValuesAppLoanType.PersonalLoan]: "Personal Loan",
    [NodifiEnumValuesAppLoanType.CommercialAsset]: "Equipment Finance",
    [NodifiEnumValuesAppLoanType.BusinessFunding]: "Business Funding",
  },
  changeApplicationTypeDialog: {
    applicationFormType: {
      [EnumsApplicationsApplicationFormType.Individual]: "Individual",
      [EnumsApplicationsApplicationFormType.Business]: "Business",
      [EnumsApplicationsApplicationFormType.Commercial]: "Commercial",
    },
  },
  enablementCoPilot: {
    headerDescription: "Co-Pilot Referral",
    toggleButton_true: "Locked",
    toggleButton_false: "Unlocked",
  },
  enablementApplicationType: {
    [NodifiEnumValuesApplicationType.ConsumerIndividual]: {
      type: "Individual Application",
      description: "for Personal Use",
    },
    [NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse]: {
      type: "Individual Application",
      description: "for Personal Use",
    },
    [NodifiEnumValuesApplicationType.ConsumerJoint]: {
      type: "Individual Application",
      description: "for Personal Use",
    },
    [NodifiEnumValuesApplicationType.CommercialCompany]: {
      type: "Business Application",
      description: "",
    },
    [NodifiEnumValuesApplicationType.CommercialPartnership]: {
      type: "Business Application",
      description: "",
    },
    [NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage]: {
      type: "Individual Application",
      description: "for Business Use",
    },
    [NodifiEnumValuesApplicationType.CommercialSoleTrader]: {
      type: "Individual Application",
      description: "for Business Use",
    },
    [NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee]: {
      type: "Individual Application",
      description: "for Business Use",
    },
    [NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee]: {
      type: "Business Application",
      description: "",
    },
    [NodifiEnumValuesApplicationType.CommercialLending]: {
      type: "Commercial Application",
      description: "",
    },
  },
  servicingExpenseItems: {
    PropertyLoans: "Property Loans",
    AssetLoans: "Asset Loans",
    UnsecuredLoans: "Unsecured Loans",
    CardsAndCredit: "Cards + Credit",
    OtherExpenses: "Other Expenses",
    RentAndBoard: "Rent / Board",
    Living: "Living",
  },
  recommendationReason: {
    [EnablementQuotesEnumsClientRecommendationReason.ClientBestInterest]:
      "The product is in the best interests of the client",
    [EnablementQuotesEnumsClientRecommendationReason.ClientRequested]:
      "The client specifically requested this product",
    [EnablementQuotesEnumsClientRecommendationReason.Other]: "Other",
  },
  commercialScenarioFacilityTypes: {
    [EnumsCommercialLendingFacilityType.New]: "New facility",
    [EnumsCommercialLendingFacilityType.Existing]: "Existing facility",
    [EnumsCommercialLendingFacilityType.ExistingToBeUpdated]:
      "Existing facility to be updated",
    [EnumsCommercialLendingFacilityType.ExistingToBePaidOut]:
      "Existing facility to be paid out",
  },
  commercialFeasibility: {
    [EnumsKind.Business]: "Organisations",
    [EnumsKind.Person]: "Individuals",
  },
  commercialDebtServicingMethod: {
    [EnumsCommercialLendingDebtServicingMethod.ConsolidatedGroup]:
      "Consolidated Group",
    [EnumsCommercialLendingDebtServicingMethod.SelectBusinesses]:
      "Select Entities",
  },
  referralTypeValue: {
    [EnumsReferralType.CoPilot]: "Co-Pilot",
    [EnumsReferralType.Hybrid]: "Referral",
    [EnumsReferralType.TickFlick]: "Referral",
  },
  frequencySuffix: {
    [NodifiEnumValuesFrequency.Daily]: "Days",
    [NodifiEnumValuesFrequency.Weekly]: "Weeks",
    [NodifiEnumValuesFrequency.Fortnightly]: "Fortnights",
    [NodifiEnumValuesFrequency.Monthly]: "Months",
    [NodifiEnumValuesFrequency.Quarterly]: "Quarters",
    [NodifiEnumValuesFrequency.HalfYearly]: "Half-years",
    [NodifiEnumValuesFrequency.Annual]: "Years",
    [NodifiEnumValuesFrequency.Structured]: "Months",
  },
  frequencySingularSuffix: {
    [NodifiEnumValuesFrequency.Daily]: "Day",
    [NodifiEnumValuesFrequency.Weekly]: "Week",
    [NodifiEnumValuesFrequency.Fortnightly]: "Fortnight",
    [NodifiEnumValuesFrequency.Monthly]: "Month",
    [NodifiEnumValuesFrequency.Quarterly]: "Quarter",
    [NodifiEnumValuesFrequency.HalfYearly]: "Half-year",
    [NodifiEnumValuesFrequency.Annual]: "Year",
    [NodifiEnumValuesFrequency.Structured]: "Month",
  },
  frequencyLabel: {
    [NodifiEnumValuesFrequency.Daily]: "Daily",
    [NodifiEnumValuesFrequency.Weekly]: "Weekly",
    [NodifiEnumValuesFrequency.Fortnightly]: "Fortnightly",
    [NodifiEnumValuesFrequency.Monthly]: "Monthly",
    [NodifiEnumValuesFrequency.Quarterly]: "Quarterly",
    [NodifiEnumValuesFrequency.HalfYearly]: "Half-yearly",
    [NodifiEnumValuesFrequency.Annual]: "Yearly",
    [NodifiEnumValuesFrequency.Structured]: "Monthly",
  },
  incomeSituationTypes: {
    [NodifiEnumValuesIncomeSituation.Current]: "Primary Income",
    [NodifiEnumValuesIncomeSituation.Secondary]: "Secondary Income",
    [NodifiEnumValuesIncomeSituation.Previous]: "Previous Employment",
  },
  applicationProductTypes: {
    [EnumsApplicationsProductType.InsurancePremiumFunding]:
      "Insurance Premium Funding",
    [EnumsApplicationsProductType.ChattelMortgageSSA]: "Chattel Mortgage SSA",
    [EnumsApplicationsProductType.ConsumerLoan]: "Consumer Asset Finance",
    [EnumsApplicationsProductType.LeaseNovatedLease]: "Lease / Novated Lease",
    [EnumsApplicationsProductType.RentalOperatingLease]:
      "Rental / Operating Lease",
    [EnumsApplicationsProductType.PersonalLoan]: "Consumer Personal Loan",
    [EnumsApplicationsProductType.BusinessFunding]: "Business Funding",
    [EnumsApplicationsProductType.InvestmentCommercialProperty]:
      "Investment - Commercial Property",
  },
  paymentTerms: {
    [NodifiEnumValuesPaymentTerm.InAdvance]: "Advance",
    [NodifiEnumValuesPaymentTerm.InArrears]: "Arrears",
  },
  applications: {
    introducerType: {
      [EnumsApplicationsIntroducerType.Introducer]: "Introducer",
      [EnumsApplicationsIntroducerType.IntroducerSupport]: "Introducer Support",
      [EnumsApplicationsIntroducerType.Organisation]: "Organisation",
    },
    status: {
      [EnumsApplicationsListStatus.Draft]: "Draft",
      [EnumsApplicationsListStatus.New]: "New",
      [EnumsApplicationsListStatus.Submitted]: "Submitted",
      [EnumsApplicationsListStatus.Approved]: "Approved",
      [EnumsApplicationsListStatus.Review]: "Review",
      [EnumsApplicationsListStatus.Committed]: "Committed",
      [EnumsApplicationsListStatus.ClosedLost]: "Closed - Lost",
      [EnumsApplicationsListStatus.ClosedWon]: "Closed - Won",
    },
  },
  country: {
    adjectives: country.countryAdjectives,
  },
  state: {
    adjectives: state.stateAdjectives,
  },
  crm: {
    [EnumsCrm.MyCRM]: "MyCRM",
    [EnumsCrm.NewCRM]: "NodifiCRM",
    [EnumsCrm.NodifiCRM]: "Salesforce",
    [EnumsCrm.PSP]: "Positive Salary Package",
  },
  clientPortal: {
    toggleButton_true: "Locked",
    toggleButton_false: "Unlocked",
    applications: {
      status: {
        [EnumsApplicationsListStatus.Draft]: "Draft",
        [EnumsApplicationsListStatus.Submitted]: "Submitted",
        [EnumsApplicationsListStatus.Approved]: "Approved",
        [EnumsApplicationsListStatus.Review]: "Review",
        [EnumsApplicationsListStatus.Committed]: "Committed",
        [EnumsApplicationsListStatus.ClosedLost]: "Closed",
        [EnumsApplicationsListStatus.ClosedWon]: "Closed",
      },
    },
    bankStatements: {
      entityType: {
        [BankStatementsEnumsRequestType.Individual]: "Individuals",
        [BankStatementsEnumsRequestType.BusinessEntity]: "Entities",
      },
    },
  },
  documentCollection: {
    label: {
      [DocumentCollectionEnumsDocumentType.CertifiedTrustDeed]:
        "Certified Trust Deed",
      [DocumentCollectionEnumsDocumentType.Custom]: "Custom",
      [DocumentCollectionEnumsDocumentType.DriversLicence]: "Drivers Licence",
      [DocumentCollectionEnumsDocumentType.Medicare]: "Medicare",
      [DocumentCollectionEnumsDocumentType.NoticeOfAssessment]:
        "Notice of Assessment",
      [DocumentCollectionEnumsDocumentType.Passport]: "Passport",
      [DocumentCollectionEnumsDocumentType.Payslips]: "Payslips",
      [DocumentCollectionEnumsDocumentType.ProofOfAgeCard]: "Proof of Age Card",
      [DocumentCollectionEnumsDocumentType.RentalIncome]: "Rental Income",
      [DocumentCollectionEnumsDocumentType.SelfieID]: "Selfie ID",
      [DocumentCollectionEnumsDocumentType.TaxReturn]: "Tax Return",
      [DocumentCollectionEnumsDocumentType.VisaDocumentation]:
        "Visa Documentation",
      [DocumentCollectionEnumsDocumentType.CouncilRatesNotice]:
        "Council Rates Notice",
      [DocumentCollectionEnumsDocumentType.Centrelink]: "Centrelink",
      [DocumentCollectionEnumsDocumentType.BankStatements3Months]:
        "Bank - 3 Months",
      [DocumentCollectionEnumsDocumentType.BankStatements6Months]:
        "Bank - 6 Months",
      [DocumentCollectionEnumsDocumentType.BankStatements12Months]:
        "Bank - 12 Months",
      [DocumentCollectionEnumsDocumentType.TrustDeed]: "Trust Deed",
      [DocumentCollectionEnumsDocumentType.ProfitAndLossStatement]:
        "Profit & Loss Statement",
      [DocumentCollectionEnumsDocumentType.BalanceSheet]: "Balance Sheet",
      [DocumentCollectionEnumsDocumentType.BasStatements]: "BAS Statements",
      [DocumentCollectionEnumsDocumentType.AtoIntegratedClientAccount]:
        "ATO Integrated Client Account",
      [DocumentCollectionEnumsDocumentType.AtoIncomeTaxAccount]:
        "ATO Income Tax Account",
    },
    individual: {
      [DocumentCollectionEnumsDocumentType.DriversLicence]:
        "Include the front and back of the driver's licence, please ensure the image is clear and readable, free of glare and all 4 corners of the ID is visible.",
      [DocumentCollectionEnumsDocumentType.Medicare]:
        "Front of the Medicare Card, please ensure the image is clear and readable, free of glare and all 4 corners of the ID is visible.",
      [DocumentCollectionEnumsDocumentType.NoticeOfAssessment]:
        "Most recent Notice of Assessment (NOA) generated from the Australian Taxation Office.",
      [DocumentCollectionEnumsDocumentType.Passport]:
        "Colour copy of the details page of passport including the photograph of the individual.",
      [DocumentCollectionEnumsDocumentType.Payslips]:
        "Two most recent, consecutive payslips for all current employment income",
      [DocumentCollectionEnumsDocumentType.ProofOfAgeCard]:
        "Front of the Proof of Age Card, please ensure the image is clear and readable, free of glare and all 4 corners of the ID is visible.",
      [DocumentCollectionEnumsDocumentType.RentalIncome]:
        "Please provide evidence of rental income prepared by your rental agent.",
      [DocumentCollectionEnumsDocumentType.SelfieID]:
        "As we have not met you face to face we are required by law to verify your identification.\r\n\r\n Please upload an image of yourself holding one of your photographic ID documents where both yourself and the ID are visible with the details on the document readable.\r\n\r\n Note: Before settlement the lender may require you to provide additional ID documents certified by a registered third party. Instructions on this process will be provided if required before settlement.",
      [DocumentCollectionEnumsDocumentType.TaxReturn]:
        "Two most recent personal tax returns, prepared by an accountant.",
      [DocumentCollectionEnumsDocumentType.VisaDocumentation]:
        "Visa Grant / VEVO documentation downloaded from the Department of Home Affairs (ImmiAccount).\n• VISA Approval Date\n• VISA Expiry Date\n• VISA Conditions",
      [DocumentCollectionEnumsDocumentType.CouncilRatesNotice]:
        "Most recent council rates notice for your properties.",
      [DocumentCollectionEnumsDocumentType.Centrelink]:
        "Most recent Centrelink statement noting the most recent payment and the next expected payment",
      [DocumentCollectionEnumsDocumentType.BankStatements3Months]:
        "Latest 3 months of bank statements for all accounts.",
      [DocumentCollectionEnumsDocumentType.BankStatements6Months]:
        "Latest 6 months of bank statements for all accounts.",
      [DocumentCollectionEnumsDocumentType.BankStatements12Months]:
        "Latest 12 months of bank statements for all accounts.",
    },
    entity: {
      [DocumentCollectionEnumsDocumentType.TaxReturn]:
        "Most recent two years accountant prepared trust tax returns.\r\n\r\n Please ensure the following is details for your accountant is included on the uploaded document:\r\n \n• Accountant's name \n• Best contact phone number \n• Email address \n• Business name",
      [DocumentCollectionEnumsDocumentType.ProfitAndLossStatement]:
        "Most recent two years accountant prepared profit and loss statement noting company revenue and expenses.",
      [DocumentCollectionEnumsDocumentType.BalanceSheet]:
        "Most recent two years accountant prepared balance sheet noting company assets and liabilities.",
      [DocumentCollectionEnumsDocumentType.BasStatements]:
        "Most recent quarter lodged Business Activity Statement (BAS).",
      [DocumentCollectionEnumsDocumentType.TrustDeed]:
        "Please upload the following business structure verification documents: \r\n\r\n Cover page, schedule page, execution page, and deed of amendment (if applicable).",
      [DocumentCollectionEnumsDocumentType.CertifiedTrustDeed]:
        "Please upload the following business structure verification documents:\r\n Cover page, schedule page, execution page, and deed of amendment (if applicable) certified by an acceptable certifier \r\n \nAcceptable certifiers include:\n• Justice of the Peace\n• Police Officer\n• Pharmacist\n• Chartered practicing accountant",
      [DocumentCollectionEnumsDocumentType.AtoIntegratedClientAccount]:
        "Available from the ATO portal, please include 12 months running balance for this account.",
      [DocumentCollectionEnumsDocumentType.AtoIncomeTaxAccount]:
        "Available from the ATO portal, please include 12 months running balance for this account.",
      [DocumentCollectionEnumsDocumentType.BankStatements3Months]:
        "Latest 3 months of bank statements for all accounts.",
      [DocumentCollectionEnumsDocumentType.BankStatements6Months]:
        "Latest 6 months of bank statements for all accounts.",
      [DocumentCollectionEnumsDocumentType.BankStatements12Months]:
        "Latest 12 months of bank statements for all accounts.",
    },
  },
  equifax: {
    serialNumberLabel: {
      [EquifaxEnumsCollateralClass.MotorVehicle]:
        "Vehicle Identification Number",
      [EquifaxEnumsCollateralClass.Watercraft]: "Hull Identification Number",
      [EquifaxEnumsCollateralClass.Account]: "Serial Number",
      [EquifaxEnumsCollateralClass.Agriculture]: "Serial Number",
      [EquifaxEnumsCollateralClass.AircraftEngine]: "Serial Number",
      [EquifaxEnumsCollateralClass.Airframe]: "Serial Number",
      [EquifaxEnumsCollateralClass.AllPapNoExcept]: "Serial Number",
      [EquifaxEnumsCollateralClass.AllPapWithExcept]: "Serial Number",
      [EquifaxEnumsCollateralClass.ChattelPaper]: "Serial Number",
      [EquifaxEnumsCollateralClass.CircuitLayout]: "Serial Number",
      [EquifaxEnumsCollateralClass.Copyright]: "Serial Number",
      [EquifaxEnumsCollateralClass.Crops]: "Serial Number",
      [EquifaxEnumsCollateralClass.Currency]: "Serial Number",
      [EquifaxEnumsCollateralClass.Design]: "Serial Number",
      [EquifaxEnumsCollateralClass.DocumentOfTitle]: "Serial Number",
      [EquifaxEnumsCollateralClass.FinancialProperty]: "Serial Number",
      [EquifaxEnumsCollateralClass.GeneralIntangible]: "Serial Number",
      [EquifaxEnumsCollateralClass.Helicopter]: "Serial Number",
      [EquifaxEnumsCollateralClass.IntangibleProperty]: "Serial Number",
      [EquifaxEnumsCollateralClass.IntellectualProperty]: "Serial Number",
      [EquifaxEnumsCollateralClass.IntermediatedSecurity]: "Serial Number",
      [EquifaxEnumsCollateralClass.InvestmentInstrument]: "Serial Number",
      [EquifaxEnumsCollateralClass.Livestock]: "Serial Number",
      [EquifaxEnumsCollateralClass.NegotiableInstrument]: "Serial Number",
      [EquifaxEnumsCollateralClass.OtherGoods]: "Serial Number",
      [EquifaxEnumsCollateralClass.Patent]: "Serial Number",
      [EquifaxEnumsCollateralClass.PlantBreedersRight]: "Serial Number",
      [EquifaxEnumsCollateralClass.SmallAircraft]: "Serial Number",
      [EquifaxEnumsCollateralClass.TradeMark]: "Serial Number",
      [EquifaxEnumsCollateralClass.Unsupported]: "Serial Number",
    },
  },
  knowledgeBase: {
    applicationType: {
      [NodifiBrokerBibleEnumsApplicationType.ConsumerAsset]: "Consumer Asset",
      [NodifiBrokerBibleEnumsApplicationType.PersonalLoan]:
        "Consumer Unsecured",
      [NodifiBrokerBibleEnumsApplicationType.BusinessFunding]:
        "Unsecured Business Funding",
      [NodifiBrokerBibleEnumsApplicationType.NoDoc]: "Low Doc",
      [NodifiBrokerBibleEnumsApplicationType.CommercialAsset]:
        "Commercial Asset",
    },
  },
  context: {
    ["applications"]: {
      singular: "Application",
      plural: "Applications",
    },
    ["deals"]: {
      singular: "Deal",
      plural: "Deals",
    },
    ["individuals"]: {
      singular: "Individual",
      plural: "Individuals",
    },
    ["organisations"]: {
      singular: "Organisation",
      plural: "Organisations",
    },
    ["groups"]: {
      singular: "Group",
      plural: "Groups",
    },
  },
  newCrm: {
    archiveText_false: "Archive",
    archiveText_true: "Un-Archive",
    archiveAction_false: "archive",
    archiveAction_true: "un-archive",
  },
} as const;
