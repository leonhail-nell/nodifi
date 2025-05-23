import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import DirectionsCarOutlined from '@mui/icons-material/DirectionsCarOutlined';
import FindInPage from '@mui/icons-material/FindInPage';
import FolderOpenIcon from '@mui/icons-material/FolderOpen';
import LanIcon from '@mui/icons-material/Lan';
import Star from '@mui/icons-material/Star';
import SvgIcon from '@mui/material/SvgIcon';
import {
  EquifaxEnumsCollateralClass,
  EquifaxEnumsCommercialAccountTypeCode,
  EquifaxEnumsConsumerAccountTypeCode,
  EquifaxEnumsFormRequestCountryCodeType,
  EquifaxEnumsGender,
  EquifaxEnumsProduct,
  EquifaxEnumsReportType,
  EquifaxEnumsSearchMethod,
  EquifaxEnumsSerialNumberType,
  EquifaxEnumsState,
  EquifaxEnumsStreetType,
  KeyOfEquifaxEnumsStreetType,
  NodifiEnumKindsPurchase,
  TypeOfEquifaxEnumsProduct,
} from '@nodifi/types';
import { endOfMonth, format, startOfMonth } from 'date-fns';
import { NavigationCardProps } from '../components';
import { EquifaxReportTypeRouteMapType } from '../types';
import { DateFormat } from './common';

export const EQUIFAX_FILTER_REPORT_DEFAULT_VALUE = 'All Reports';
export const EQUIFAX_FILTER_USER_DEFAULT_VALUE = 'All Users';
export const EQUIFAX_DEFAULT_ERROR_CODE = 400;
export const EQUIFAX_DEFAULT_ROWS_PER_PAGE = 20;
export const EQUIFAX_PPSR_SEARCH_CERTIFICATE = 'Search Certificate';
export const EQUIFAX_FIRST_DATE_OF_MONTH = format(startOfMonth(new Date()), DateFormat.YEAR_MONTH_DAY);
export const EQUIFAX_END_DATE_OF_MONTH = format(endOfMonth(new Date()), DateFormat.YEAR_MONTH_DAY);

export const EquifaxReportIconMap: {
  [key in TypeOfEquifaxEnumsProduct]: typeof SvgIcon;
} = {
  [EquifaxEnumsProduct.ScoreSeeker]: Star,
  [EquifaxEnumsProduct.EquifaxApply]: DirectionsCarOutlined,
  [EquifaxEnumsProduct.EquifaxCommercialApply]: BusinessOutlined,
  [EquifaxEnumsProduct.CompanyFileCurrent]: FolderOpenIcon,
  [EquifaxEnumsProduct.CompanyFileComprehensive]: DirectionsCarOutlined,
  [EquifaxEnumsProduct.PPSRSearch]: FindInPage,
  [EquifaxEnumsProduct.CompanyBeneficialOwnership]: LanIcon,
};

export const EquifaxReportRouteMap: {
  [key in TypeOfEquifaxEnumsProduct]: string;
} = {
  [EquifaxEnumsProduct.ScoreSeeker]: 'score-seeker',
  [EquifaxEnumsProduct.EquifaxApply]: 'apply',
  [EquifaxEnumsProduct.EquifaxCommercialApply]: 'commercial-apply',
  [EquifaxEnumsProduct.CompanyFileCurrent]: 'company-file-current',
  [EquifaxEnumsProduct.CompanyFileComprehensive]: 'company-file-comprehensive',
  [EquifaxEnumsProduct.PPSRSearch]: 'ppsr',
  [EquifaxEnumsProduct.CompanyBeneficialOwnership]: 'beneficial-owner',
};

export const getEquifaxCollateralClassByKind = (kind?: string) => {
  switch (kind) {
    case NodifiEnumKindsPurchase.MotorVehicle:
    case NodifiEnumKindsPurchase.HeavyVehicles:
    case NodifiEnumKindsPurchase.Bus:
    case NodifiEnumKindsPurchase.Crane:
    case NodifiEnumKindsPurchase.YellowGoods:
    case NodifiEnumKindsPurchase.PrimeMover:
    case NodifiEnumKindsPurchase.RigidTruck45t:
    case NodifiEnumKindsPurchase.AgriculturalMachinery:
    case NodifiEnumKindsPurchase.TrailBikeUnregistered:
    case NodifiEnumKindsPurchase.MotorbikeRoadRegistered:
    case NodifiEnumKindsPurchase.Motorhome:
    case NodifiEnumKindsPurchase.CamperTrailer:
    case NodifiEnumKindsPurchase.HorseFloat:
    case NodifiEnumKindsPurchase.Caravan:
    case NodifiEnumKindsPurchase.LightTrailer:
      return EquifaxEnumsCollateralClass.MotorVehicle;
    case NodifiEnumKindsPurchase.Jetski:
    case NodifiEnumKindsPurchase.BoatMoared:
    case NodifiEnumKindsPurchase.BoatTrailered:
    case NodifiEnumKindsPurchase.MarineEngine:
      return EquifaxEnumsCollateralClass.Watercraft;
    case NodifiEnumKindsPurchase.ComputerHardware:
    case NodifiEnumKindsPurchase.IndustrialPlantLathesEtc:
    case NodifiEnumKindsPurchase.LeisureGoods:
    case NodifiEnumKindsPurchase.SolarEquipment:
    case NodifiEnumKindsPurchase.POSSystems:
    case NodifiEnumKindsPurchase.OtherNotListed:
    case NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc:
    case NodifiEnumKindsPurchase.MedicalEquipment:
    case NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc:
    case NodifiEnumKindsPurchase.OtherEquipment:
      return EquifaxEnumsCollateralClass.OtherGoods;
    default:
      return null;
  }
};

export const EquifaxReportTypeMap: NavigationCardProps[] = [
  {
    title: 'Score Seeker',
    type: 'vertical',
    route: 'score-seeker',
    icon: Star,
    chip: {
      label: '$0',
    },
  },
  {
    title: 'Equifax Apply',
    type: 'vertical',
    icon: DirectionsCarOutlined,
    route: 'apply',
    chip: {
      label: '$0',
    },
  },
  {
    title: 'Equifax Commercial Apply',
    type: 'vertical',
    icon: BusinessOutlined,
    route: 'commercial-apply',
    chip: {
      label: '$0',
    },
  },
  {
    title: 'Company File (Current)',
    type: 'vertical',
    icon: FolderOpenIcon,
    route: 'company-file-current',
    chip: {
      label: '$0',
    },
  },
  {
    title: 'Company File (Comprehensive)',
    type: 'vertical',
    icon: DirectionsCarOutlined,
    chip: {
      label: '$0',
    },
  },
  {
    title: 'PPSR Search',
    type: 'vertical',
    icon: FindInPage,
    route: 'ppsr',
    chip: {
      label: '$0',
    },
  },
  {
    title: 'Company Beneficial Ownership',
    type: 'vertical',
    icon: LanIcon,
    route: 'beneficial-owner',
    chip: {
      label: '$0',
    },
  },
];

export const EquifaxStateOptions = [
  { label: 'Australian Capital Territory', value: EquifaxEnumsState.AustralianCapitalTerritory },
  { label: 'New South Wales', value: EquifaxEnumsState.NewSouthWales },
  { label: 'Northern Territory', value: EquifaxEnumsState.NorthernTerritory },
  { label: 'New Zealand', value: EquifaxEnumsState.NewZealand },
  { label: 'Queensland', value: EquifaxEnumsState.Queensland },
  { label: 'South Australia', value: EquifaxEnumsState.SouthAustralia },
  { label: 'Tasmania', value: EquifaxEnumsState.Tasmania },
  { label: 'Victoria', value: EquifaxEnumsState.Victoria },
  { label: 'Western Australia', value: EquifaxEnumsState.WesternAustralia },
];

export const EquifaxGenderOptions = [
  {
    label: 'Male',
    value: EquifaxEnumsGender.Male,
  },
  {
    label: 'Female',
    value: EquifaxEnumsGender.Female,
  },
  {
    label: 'Unknown',
    value: EquifaxEnumsGender.Unknown,
  },
];

export const EquifaxStreetTypeOptions = Object.keys(EquifaxEnumsStreetType).map((type) => {
  return {
    label: type,
    value: EquifaxEnumsStreetType[type as KeyOfEquifaxEnumsStreetType],
  };
});

export const EquifaxConsumerAccountTypeOptions = [
  { label: 'Auto Loan', value: EquifaxEnumsConsumerAccountTypeCode.AutoLoan },
  { label: 'Buy Now Pay Later Facility', value: EquifaxEnumsConsumerAccountTypeCode.BuyNowPayLaterFacility },
  { label: 'Buy Now Pay Later Transaction', value: EquifaxEnumsConsumerAccountTypeCode.BuyNowPayLaterTransaction },
  { label: 'Continuing Credit Contract', value: EquifaxEnumsConsumerAccountTypeCode.ContinuingCreditContract },
  { label: 'Charge Card', value: EquifaxEnumsConsumerAccountTypeCode.ChargeCard },
  { label: 'Overdraft', value: EquifaxEnumsConsumerAccountTypeCode.Overdraft },
  { label: 'Personal Loan Fixed Term', value: EquifaxEnumsConsumerAccountTypeCode.PersonalLoanFixedTerm },
  { label: 'Personal Loan Revolving', value: EquifaxEnumsConsumerAccountTypeCode.PersonalLoanRevolving },
  { label: 'Equipment Hire Or Rental', value: EquifaxEnumsConsumerAccountTypeCode.EquipmentHireOrRental },
  { label: 'Real Property Mortgage', value: EquifaxEnumsConsumerAccountTypeCode.RealPropertyMortgage },
  { label: 'Telecommunications Services', value: EquifaxEnumsConsumerAccountTypeCode.TelecommunicationsServices },
  { label: 'Utilities', value: EquifaxEnumsConsumerAccountTypeCode.Utilities },
];

export const EquifaxCommercialAccountTypeOptions = [
  { label: 'Bridging Finance', value: EquifaxEnumsCommercialAccountTypeCode.BridgingFinance },
  { label: 'Bill Of Sale', value: EquifaxEnumsCommercialAccountTypeCode.BillOfSale },
  { label: 'Cash On Delivery', value: EquifaxEnumsCommercialAccountTypeCode.CashOnDelivery },
  { label: 'Cheque', value: EquifaxEnumsCommercialAccountTypeCode.Cheque },
  { label: 'Credit Card', value: EquifaxEnumsCommercialAccountTypeCode.CreditCard },
  { label: 'Commercial Rental', value: EquifaxEnumsCommercialAccountTypeCode.CommercialRental },
  { label: 'Dealership', value: EquifaxEnumsCommercialAccountTypeCode.Dealership },
  { label: 'Deferred Payment Debit Card', value: EquifaxEnumsCommercialAccountTypeCode.DeferredPaymentDebitCard },
  { label: 'Factored Account', value: EquifaxEnumsCommercialAccountTypeCode.FactoredAccount },
  { label: 'Hire Purchase', value: EquifaxEnumsCommercialAccountTypeCode.HirePurchase },
  { label: 'Leasing', value: EquifaxEnumsCommercialAccountTypeCode.Leasing },
  { label: 'Lending Proposal', value: EquifaxEnumsCommercialAccountTypeCode.LendingProposal },
  { label: 'Bank Overdraft', value: EquifaxEnumsCommercialAccountTypeCode.BankOverdraft },
  { label: 'Premium Finance', value: EquifaxEnumsCommercialAccountTypeCode.PremiumFinance },
  { label: 'PPersonal Loan', value: EquifaxEnumsCommercialAccountTypeCode.PPersonalLoan },
  { label: 'Real Estate Mortgage', value: EquifaxEnumsCommercialAccountTypeCode.RealEstateMortgage },
  { label: 'Search Request', value: EquifaxEnumsCommercialAccountTypeCode.SearchRequest },
  { label: 'Trade Finance', value: EquifaxEnumsCommercialAccountTypeCode.TradeFinance },
  { label: 'Telecommunication Services', value: EquifaxEnumsCommercialAccountTypeCode.TelecommunicationServices },
  { label: 'Utilities', value: EquifaxEnumsCommercialAccountTypeCode.Utilities },
  { label: 'Wholesale Finance', value: EquifaxEnumsCommercialAccountTypeCode.WholesaleFinance },
  { label: 'SevenDay Account', value: EquifaxEnumsCommercialAccountTypeCode.SevenDayAccount },
  { label: 'Thirty Day Account', value: EquifaxEnumsCommercialAccountTypeCode.ThirtyDayAccount },
  { label: 'Sixty Day Account', value: EquifaxEnumsCommercialAccountTypeCode.SixtyDayAccount },
  { label: 'Ninety Day Account', value: EquifaxEnumsCommercialAccountTypeCode.NinetyDayAccount },
];

export const EquifaxCountryCodeOptions = [
  { value: EquifaxEnumsFormRequestCountryCodeType.Australia, label: 'Australia' },
  { value: EquifaxEnumsFormRequestCountryCodeType.NewZealand, label: 'New Zealand' },
];

export const EquifaxTabs = {
  AvailableReports: '1',
  ReportHistory: '2',
};

export const EquifaxPPSRDetailsTabs = {
  certificate: '1',
  attachments: '2',
};

export const EquifaxReportTypeRouteMap: EquifaxReportTypeRouteMapType = {
  [EquifaxEnumsReportType.ScoreSeeker]: 'score-seeker',
  [EquifaxEnumsReportType.Apply]: 'apply',
  [EquifaxEnumsReportType.CommercialApply]: 'commercial-apply',
  [EquifaxEnumsReportType.PpsrSearch]: 'ppsr',
  [EquifaxEnumsReportType.CompanyFileComprehensive]: 'comprehensive',
  [EquifaxEnumsReportType.CompanyFileCurrent]: 'company-file-current',
  [EquifaxEnumsReportType.CompanyBeneficialOwnership]: 'beneficial-owner',
};

export const EquifaxPPSRSearchMethodOptions = [
  { label: 'Serial Number', value: EquifaxEnumsSearchMethod.SerialNumber },
  { label: 'Registration Number', value: EquifaxEnumsSearchMethod.RegistrationNumber },
];

export const EquifaxEnumsCollateralClassOptions = [
  { label: 'Account', value: EquifaxEnumsCollateralClass.Account },
  { label: 'Airframe', value: EquifaxEnumsCollateralClass.Airframe },
  { label: 'Aircraft Engine', value: EquifaxEnumsCollateralClass.AircraftEngine },
  { label: 'Agriculture', value: EquifaxEnumsCollateralClass.Agriculture },
  { label: 'All Pap No Except', value: EquifaxEnumsCollateralClass.AllPapNoExcept },
  { label: 'All Pap With Except', value: EquifaxEnumsCollateralClass.AllPapWithExcept },
  { label: 'Chattel Paper', value: EquifaxEnumsCollateralClass.ChattelPaper },
  { label: 'Circuit Layout', value: EquifaxEnumsCollateralClass.CircuitLayout },
  { label: 'Copyright', value: EquifaxEnumsCollateralClass.Copyright },
  { label: 'Crops', value: EquifaxEnumsCollateralClass.Crops },
  { label: 'Currency', value: EquifaxEnumsCollateralClass.Currency },
  { label: 'Design', value: EquifaxEnumsCollateralClass.Design },
  { label: 'Document Of Title', value: EquifaxEnumsCollateralClass.DocumentOfTitle },
  { label: 'Financial Property', value: EquifaxEnumsCollateralClass.FinancialProperty },
  { label: 'General Intangible', value: EquifaxEnumsCollateralClass.GeneralIntangible },
  { label: 'Helicopter', value: EquifaxEnumsCollateralClass.Helicopter },
  { label: 'Intangible Property', value: EquifaxEnumsCollateralClass.IntangibleProperty },
  { label: 'Intellectual Property', value: EquifaxEnumsCollateralClass.IntellectualProperty },
  { label: 'Intermediated Security', value: EquifaxEnumsCollateralClass.IntermediatedSecurity },
  { label: 'Investment Instrument', value: EquifaxEnumsCollateralClass.InvestmentInstrument },
  { label: 'Livestock', value: EquifaxEnumsCollateralClass.Livestock },
  { label: 'Motor Vehicle', value: EquifaxEnumsCollateralClass.MotorVehicle },
  { label: 'Negotiable Instrument', value: EquifaxEnumsCollateralClass.NegotiableInstrument },
  { label: 'Other Goods', value: EquifaxEnumsCollateralClass.OtherGoods },
  { label: 'Patent', value: EquifaxEnumsCollateralClass.Patent },
  { label: 'Plant Breeders Right', value: EquifaxEnumsCollateralClass.PlantBreedersRight },
  { label: 'Small Aircraft', value: EquifaxEnumsCollateralClass.SmallAircraft },
  { label: 'TradeMark', value: EquifaxEnumsCollateralClass.TradeMark },
  { label: 'Unsupported', value: EquifaxEnumsCollateralClass.Unsupported },
  { label: 'Watercraft', value: EquifaxEnumsCollateralClass.Watercraft },
];

export const EquifaxEnumsSerialNumberTypeOptions = [
  {
    label: 'Aircraft Engine Manufacturers Number',
    value: EquifaxEnumsSerialNumberType.AircraftEngineManufacturersNumber,
  },
  {
    label: 'Aircraft Nationality Code And Registration Mark',
    value: EquifaxEnumsSerialNumberType.AircraftNationalityCodeAndRegistrationMark,
  },
  { label: 'Airframe Manufacturers Number', value: EquifaxEnumsSerialNumberType.AirframeManufacturersNumber },
  { label: 'Chassis Number', value: EquifaxEnumsSerialNumberType.ChassisNumber },
  { label: 'Design Number', value: EquifaxEnumsSerialNumberType.DesignNumber },
  { label: 'Helicopter Manufacturers Number', value: EquifaxEnumsSerialNumberType.HelicopterManufacturersNumber },
  { label: 'Hin', value: EquifaxEnumsSerialNumberType.Hin },
  { label: 'Motor Vehicle Manufacturers Number', value: EquifaxEnumsSerialNumberType.MotorVehicleManufacturersNumber },
  { label: 'Official Number', value: EquifaxEnumsSerialNumberType.OfficialNumber },
  { label: 'Patent Number', value: EquifaxEnumsSerialNumberType.PatentNumber },
  { label: 'Plant Breeders Right Number', value: EquifaxEnumsSerialNumberType.PlantBreedersRightNumber },
  { label: 'Trade Mark Number', value: EquifaxEnumsSerialNumberType.TradeMarkNumber },
  { label: 'Unsupported', value: EquifaxEnumsSerialNumberType.Unsupported },
  { label: 'Unknown Motor Vehicle Identifier', value: EquifaxEnumsSerialNumberType.Unsupported },
  { label: 'Vin', value: EquifaxEnumsSerialNumberType.Vin },
];

export const EquifaxCollateralClassMotorVehicleOptions = [
  {
    label: 'Vin',
    value: EquifaxEnumsSerialNumberType.Vin,
  },
  {
    label: 'Chassis Number',
    value: EquifaxEnumsSerialNumberType.ChassisNumber,
  },
  {
    label: 'Motor Vehicle Manufacturers Number',
    value: EquifaxEnumsSerialNumberType.MotorVehicleManufacturersNumber,
  },
  {
    label: 'Unknown Motor Vehicle Identifier',
    value: EquifaxEnumsSerialNumberType.Unsupported,
  },
];

export const EquifaxCollateralClassWatercraftOptions = [
  {
    label: 'Hin',
    value: EquifaxEnumsSerialNumberType.Hin,
  },
  {
    label: 'Official Number',
    value: EquifaxEnumsSerialNumberType.OfficialNumber,
  },
];

export const EquifaxCollateralClassAircraftOptions = [
  {
    label: 'Aircraft Engine Manufacturers Number',
    value: EquifaxEnumsSerialNumberType.AircraftEngineManufacturersNumber,
  },
  {
    label: 'Airframe Manufacturers Number',
    value: EquifaxEnumsSerialNumberType.AirframeManufacturersNumber,
  },
  {
    label: 'Helicopter Manufacturers Number',
    value: EquifaxEnumsSerialNumberType.HelicopterManufacturersNumber,
  },
  {
    label: 'Aircraft Nationality Code And Registration Mark',
    value: EquifaxEnumsSerialNumberType.AircraftNationalityCodeAndRegistrationMark,
  },
];

export const EquifaxCollateralClassIntellectualPropertyOptions = [
  {
    label: 'Patent Number',
    value: EquifaxEnumsSerialNumberType.PatentNumber,
  },
  {
    label: 'Trade Mark Number',
    value: EquifaxEnumsSerialNumberType.TradeMarkNumber,
  },
  {
    label: 'Design Number',
    value: EquifaxEnumsSerialNumberType.DesignNumber,
  },
  {
    label: 'Plant Breeders Right Number',
    value: EquifaxEnumsSerialNumberType.PlantBreedersRightNumber,
  },
];

export const EquifaxCollateralClassUnsupportedOptions = [
  {
    label: 'Unsupported',
    value: EquifaxEnumsSerialNumberType.Unsupported,
  },
];

export const EquifaxSummaryDateFilter = {
  startDate: 'startDate',
  endDate: 'endDate',
} as const;

export const EquifaxIndividualForBusinessUse: TypeOfEquifaxEnumsProduct[] = [
  EquifaxEnumsProduct.EquifaxApply,
  EquifaxEnumsProduct.EquifaxCommercialApply,
];

export const EquifaxBusinessEntity: TypeOfEquifaxEnumsProduct[] = [
  EquifaxEnumsProduct.CompanyBeneficialOwnership,
  EquifaxEnumsProduct.CompanyFileCurrent,
];
