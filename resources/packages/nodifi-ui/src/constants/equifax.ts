import { NavigationCardProps } from '@/components';
import { EquifaxReportTypeRouteMapType } from '@/types';
import {
  EquifaxEnumsCollateralClass,
  EquifaxEnumsCommercialAccountTypeCode,
  EquifaxEnumsConsumerAccountTypeCode,
  EquifaxEnumsFormRequestCountryCodeType,
  EquifaxEnumsGender,
  EquifaxEnumsReportType,
  EquifaxEnumsSearchMethod,
  EquifaxEnumsSerialNumberType,
  EquifaxEnumsState,
  EquifaxEnumsStreetType,
  KeyOfEquifaxEnumsStreetType,
} from '@/types/enums';
import { BusinessOutlined, DirectionsCarOutlined, FindInPage, Star } from '@mui/icons-material';

export const EQUIFAX_FILTER_REPORT_DEFAULT_VALUE = 'All Reports';
export const EQUIFAX_FILTER_USER_DEFAULT_VALUE = 'All Users';
export const EQUIFAX_DEFAULT_ERROR_CODE = 400;
export const EQUIFAX_DEFAULT_ROWS_PER_PAGE = 20;
export const EQUIFAX_PPSR_SEARCH_CERTIFICATE = 'Search Certificate';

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
    icon: DirectionsCarOutlined,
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
  [EquifaxEnumsReportType.CompanyFileCurrent]: 'current',
};

export const EquifaxPPSRSearchMethodOptions = [
  { label: 'Serial Number', value: EquifaxEnumsSearchMethod.SerialNumber },
  { label: 'Registration Number', value: EquifaxEnumsSearchMethod.RegistrationNumber },
];

export const EquifaxEnumsCollateralClassOptions = [
  { label: 'Account', value: EquifaxEnumsCollateralClass.Account },
  { label: 'Airframe', value: EquifaxEnumsCollateralClass.Airframe },
  { label: 'AircraftEngine', value: EquifaxEnumsCollateralClass.AircraftEngine },
  { label: 'Agriculture', value: EquifaxEnumsCollateralClass.Agriculture },
  { label: 'AllPapNoExcept', value: EquifaxEnumsCollateralClass.AllPapNoExcept },
  { label: 'AllPapWithExcept', value: EquifaxEnumsCollateralClass.AllPapWithExcept },
  { label: 'ChattelPaper', value: EquifaxEnumsCollateralClass.ChattelPaper },
  { label: 'CircuitLayout', value: EquifaxEnumsCollateralClass.CircuitLayout },
  { label: 'Copyright', value: EquifaxEnumsCollateralClass.Copyright },
  { label: 'Crops', value: EquifaxEnumsCollateralClass.Crops },
  { label: 'Currency', value: EquifaxEnumsCollateralClass.Currency },
  { label: 'Design', value: EquifaxEnumsCollateralClass.Design },
  { label: 'DocumentOfTitle', value: EquifaxEnumsCollateralClass.DocumentOfTitle },
  { label: 'FinancialProperty', value: EquifaxEnumsCollateralClass.FinancialProperty },
  { label: 'GeneralIntangible', value: EquifaxEnumsCollateralClass.GeneralIntangible },
  { label: 'Helicopter', value: EquifaxEnumsCollateralClass.Helicopter },
  { label: 'IntangibleProperty', value: EquifaxEnumsCollateralClass.IntangibleProperty },
  { label: 'IntellectualProperty', value: EquifaxEnumsCollateralClass.IntellectualProperty },
  { label: 'IntermediatedSecurity', value: EquifaxEnumsCollateralClass.IntermediatedSecurity },
  { label: 'InvestmentInstrument', value: EquifaxEnumsCollateralClass.InvestmentInstrument },
  { label: 'Livestock', value: EquifaxEnumsCollateralClass.Livestock },
  { label: 'MotorVehicle', value: EquifaxEnumsCollateralClass.MotorVehicle },
  { label: 'NegotiableInstrument', value: EquifaxEnumsCollateralClass.NegotiableInstrument },
  { label: 'OtherGoods', value: EquifaxEnumsCollateralClass.OtherGoods },
  { label: 'Patent', value: EquifaxEnumsCollateralClass.Patent },
  { label: 'PlantBreedersRight', value: EquifaxEnumsCollateralClass.PlantBreedersRight },
  { label: 'SmallAircraft', value: EquifaxEnumsCollateralClass.SmallAircraft },
  { label: 'TradeMark', value: EquifaxEnumsCollateralClass.TradeMark },
  { label: 'Unsupported', value: EquifaxEnumsCollateralClass.Unsupported },
  { label: 'Watercraft', value: EquifaxEnumsCollateralClass.Watercraft },
];

export const EquifaxEnumsSerialNumberTypeOptions = [
  { label: 'AircraftEngineManufacturersNumber', value: EquifaxEnumsSerialNumberType.AircraftEngineManufacturersNumber },
  {
    label: 'AircraftNationalityCodeAndRegistrationMark',
    value: EquifaxEnumsSerialNumberType.AircraftNationalityCodeAndRegistrationMark,
  },
  { label: 'AirframeManufacturersNumber', value: EquifaxEnumsSerialNumberType.AirframeManufacturersNumber },
  { label: 'ChassisNumber', value: EquifaxEnumsSerialNumberType.ChassisNumber },
  { label: 'DesignNumber', value: EquifaxEnumsSerialNumberType.DesignNumber },
  { label: 'HelicopterManufacturersNumber', value: EquifaxEnumsSerialNumberType.HelicopterManufacturersNumber },
  { label: 'Hin', value: EquifaxEnumsSerialNumberType.Hin },
  { label: 'MotorVehicleManufacturersNumber', value: EquifaxEnumsSerialNumberType.MotorVehicleManufacturersNumber },
  { label: 'OfficialNumber', value: EquifaxEnumsSerialNumberType.OfficialNumber },
  { label: 'PatentNumber', value: EquifaxEnumsSerialNumberType.PatentNumber },
  { label: 'PlantBreedersRightNumber', value: EquifaxEnumsSerialNumberType.PlantBreedersRightNumber },
  { label: 'TradeMarkNumber', value: EquifaxEnumsSerialNumberType.TradeMarkNumber },
  { label: 'Unsupported', value: EquifaxEnumsSerialNumberType.Unsupported },
  { label: 'UnknownMotorVehicleIdentifier', value: EquifaxEnumsSerialNumberType.UnknownMotorVehicleIdentifier },
  { label: 'Vin', value: EquifaxEnumsSerialNumberType.Vin },
];

export const EquifaxCollateralClassMotorVehicleOptions = [
  {
    label: EquifaxEnumsSerialNumberType.Vin,
    value: EquifaxEnumsSerialNumberType.Vin,
  },
  {
    label: EquifaxEnumsSerialNumberType.ChassisNumber,
    value: EquifaxEnumsSerialNumberType.ChassisNumber,
  },
  {
    label: EquifaxEnumsSerialNumberType.MotorVehicleManufacturersNumber,
    value: EquifaxEnumsSerialNumberType.MotorVehicleManufacturersNumber,
  },
  {
    label: EquifaxEnumsSerialNumberType.UnknownMotorVehicleIdentifier,
    value: EquifaxEnumsSerialNumberType.UnknownMotorVehicleIdentifier,
  },
];

export const EquifaxCollateralClassWatercraftOptions = [
  {
    label: EquifaxEnumsSerialNumberType.Hin,
    value: EquifaxEnumsSerialNumberType.Hin,
  },
  {
    label: EquifaxEnumsSerialNumberType.OfficialNumber,
    value: EquifaxEnumsSerialNumberType.OfficialNumber,
  },
];

export const EquifaxCollateralClassAircraftOptions = [
  {
    label: EquifaxEnumsSerialNumberType.AircraftEngineManufacturersNumber,
    value: EquifaxEnumsSerialNumberType.AircraftEngineManufacturersNumber,
  },
  {
    label: EquifaxEnumsSerialNumberType.AirframeManufacturersNumber,
    value: EquifaxEnumsSerialNumberType.AirframeManufacturersNumber,
  },
  {
    label: EquifaxEnumsSerialNumberType.HelicopterManufacturersNumber,
    value: EquifaxEnumsSerialNumberType.HelicopterManufacturersNumber,
  },
  {
    label: EquifaxEnumsSerialNumberType.AircraftNationalityCodeAndRegistrationMark,
    value: EquifaxEnumsSerialNumberType.AircraftNationalityCodeAndRegistrationMark,
  },
];

export const EquifaxCollateralClassIntellectualPropertyOptions = [
  {
    label: EquifaxEnumsSerialNumberType.PatentNumber,
    value: EquifaxEnumsSerialNumberType.PatentNumber,
  },
  {
    label: EquifaxEnumsSerialNumberType.TradeMarkNumber,
    value: EquifaxEnumsSerialNumberType.TradeMarkNumber,
  },
  {
    label: EquifaxEnumsSerialNumberType.DesignNumber,
    value: EquifaxEnumsSerialNumberType.DesignNumber,
  },
  {
    label: EquifaxEnumsSerialNumberType.PlantBreedersRightNumber,
    value: EquifaxEnumsSerialNumberType.PlantBreedersRightNumber,
  },
];

export const EquifaxCollateralClassUnsupportedOptions = [
  {
    label: 'Unsupported',
    value: EquifaxEnumsSerialNumberType.Unsupported,
  },
];
