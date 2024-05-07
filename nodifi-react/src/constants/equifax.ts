import { NavigationCardProps } from '@/components';
import { EquifaxReportTypeRouteMapType } from '@/types';
import {
  EquifaxEnumsCommercialAccountTypeCode,
  EquifaxEnumsConsumerAccountTypeCode,
  EquifaxEnumsFormRequestCountryCodeType,
  EquifaxEnumsGender,
  EquifaxEnumsReportType,
  EquifaxEnumsState,
  EquifaxEnumsStreetType,
  KeyOfEquifaxEnumsStreetType,
} from '@/types/enums';
import { BusinessOutlined, DirectionsCarOutlined, Star } from '@mui/icons-material';

export const EQUIFAX_FILTER_REPORT_DEFAULT_VALUE = 'All Reports';
export const EQUIFAX_FILTER_USER_DEFAULT_VALUE = 'All Users';
export const EQUIFAX_DEFAULT_ERROR_CODE = 400;
export const EQUIFAX_DEFAULT_ROWS_PER_PAGE = 20;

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
    disabled: true,
    icon: Star,
    chip: {
      label: '$0',
    },
  },
  {
    title: 'Company File (Comprehensive)',
    type: 'vertical',
    disabled: true,
    icon: Star,
    chip: {
      label: '$0',
    },
  },
  {
    title: 'PPSR Search',
    type: 'vertical',
    disabled: true,
    icon: Star,
    chip: {
      label: '$0',
    },
  },
];

export const equifaxStateOptions = [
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

export const equifaxGenderOptions = [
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

export const equifaxStreetTypeOptions = Object.keys(EquifaxEnumsStreetType).map((type) => {
  return {
    label: type,
    value: EquifaxEnumsStreetType[type as KeyOfEquifaxEnumsStreetType],
  };
});

export const equifaxConsumerAccountTypeOptions = [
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

export const equifaxCommercialAccountTypeOptions = [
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

export const equifaxCountryCodeOptions = [
  { value: EquifaxEnumsFormRequestCountryCodeType.Australia, label: 'Australia' },
  { value: EquifaxEnumsFormRequestCountryCodeType.NewZealand, label: 'New Zealand' },
];

export const EquifaxTabs = {
  AvailableReports: '1',
  ReportHistory: '2',
};

export const EquifaxReportTypeRouteMap: EquifaxReportTypeRouteMapType = {
  [EquifaxEnumsReportType.ScoreSeeker]: 'score-seeker',
  [EquifaxEnumsReportType.Apply]: 'apply',
  [EquifaxEnumsReportType.CommercialApply]: 'commercial-apply',
  [EquifaxEnumsReportType.PpsrSearch]: 'ppsr',
  [EquifaxEnumsReportType.CompanyFileComprehensive]: 'comprehensive',
  [EquifaxEnumsReportType.CompanyFileCurrent]: 'current',
};
