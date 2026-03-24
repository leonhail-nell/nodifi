import { t } from '@nodifi/i18n';
import {
  EnumsReferralHubsReferralHubFeeType,
  EnumsReferralType,
  NodifiEnumKindsPurchase,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesLoanType,
  PartnerPortalReferralsEnumsInterval,
} from '@nodifi/types';
import { DashboardFiltersType, OverviewFiltersType } from '../types';

export const ApplicationLayoutEvent = {
  HideNavigation: 'hide-inertia-navigation',
} as const;

export const FinanceAmountDefault = {
  minimumNaf: '0',
  maximumNaf: null,
  feePaid: '0',
} as const;

export const ReferralPlatFeeDefault = [FinanceAmountDefault];

export const ReferralPercentageFeeDefault = [
  {
    amount: '',
    maximum: '',
  },
];

export const ReferralFeePricingMethodOptions = [
  {
    label: 'Flat fee based on NAF',
    value: EnumsReferralHubsReferralHubFeeType.FlatFee,
  },
  {
    label: 'Percentage of Upfront revenue',
    value: EnumsReferralHubsReferralHubFeeType.Percentage,
  },
];

export const FinancialYearOptions = [
  {
    label: PartnerPortalReferralsEnumsInterval.ThisFinancialYear,
    value: PartnerPortalReferralsEnumsInterval.ThisFinancialYear,
  },
  {
    label: PartnerPortalReferralsEnumsInterval.LastFinancialYear,
    value: PartnerPortalReferralsEnumsInterval.LastFinancialYear,
  },
  {
    label: PartnerPortalReferralsEnumsInterval.ThisMonth,
    value: PartnerPortalReferralsEnumsInterval.ThisMonth,
  },
];

export const ApplicationStatusFilterOptions = [
  {
    label: NodifiEnumValuesApplicationStatus.Approved,
    value: NodifiEnumValuesApplicationStatus.Approved,
  },
  {
    label: NodifiEnumValuesApplicationStatus.ClosedLost,
    value: NodifiEnumValuesApplicationStatus.ClosedLost,
  },
  {
    label: NodifiEnumValuesApplicationStatus.ClosedWon,
    value: NodifiEnumValuesApplicationStatus.ClosedWon,
  },
  {
    label: NodifiEnumValuesApplicationStatus.Committed,
    value: NodifiEnumValuesApplicationStatus.Committed,
  },
  {
    label: NodifiEnumValuesApplicationStatus.Draft,
    value: NodifiEnumValuesApplicationStatus.Draft,
  },
  {
    label: NodifiEnumValuesApplicationStatus.Review,
    value: NodifiEnumValuesApplicationStatus.Review,
  },
  {
    label: NodifiEnumValuesApplicationStatus.Submitted,
    value: NodifiEnumValuesApplicationStatus.Submitted,
  },
];

export const OverviewFilterFields = {
  interval: 'interval',
  referralHub: 'referralHub',
  showOwnReferrals: 'showOwnReferrals',
} as const;

export const OverviewDefaultFilter: OverviewFiltersType = {
  interval: {
    active: true,
    value: PartnerPortalReferralsEnumsInterval.ThisFinancialYear,
  },
  showOwnReferrals: {
    active: true,
    value: '0',
  },
  referralHub: {
    active: true,
    value: 'all',
  },
};

export const DashboardFilterFields = {
  dateFrom: 'dateFrom',
  dateTo: 'dateTo',
  user: 'user',
  referralHub: 'referralHub',
  statuses: 'statuses',
} as const;

export const DashboardDefaultFilter: DashboardFiltersType = {
  dateFrom: {
    active: false,
    value: null,
  },
  dateTo: {
    active: false,
    value: null,
  },
  user: {
    active: true,
    value: 'all',
  },
  referralHub: {
    active: true,
    value: 'all',
  },
  statuses: {
    active: true,
    value: ['all'],
  },
};

export const LMGAssetFinance = 'LMG Asset Finance';

export const AssetFinanceExchangeLogo = `${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-dark.svg`;
export const AssetFinanceExchangeLogoSmall = `${import.meta.env.VITE_S3_URL}/img/afx-logo-small.svg`;

export const MAX_LOAN_AMOUNT = 99_999_999;

export const REFERRAL_MAX_FILES = 10;
export const REFERRAL_VALID_MIME_TYPES = [
  'application/pdf',
  'image/jpeg',
  'image/png',
  'application/msword',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
] as const;

export const ReferralTypeOptions = (referralHub?: App.ReferralHubs.Data.ReferralHubData) => [
  {
    title: 'Tick’n’Flick',
    subTitle: `Submit the quick referral form so ${referralHub?.name} can get in contact with your client and process the application.`,
    value: EnumsReferralType.TickFlick,
  },
  {
    title: 'Co-Pilot Full Application',
    subTitle: `This referral type allows you to maintain 100% control of the customer communication and loan setup details while using the ${referralHub?.name} team for guidance and processing support.`,
    value: EnumsReferralType.CoPilot,
  },
];

export const CommercialLoanPurposeOptions = [
  {
    category: NodifiEnumValuesLoanType.Unsecured,
    label: NodifiEnumValuesLoanType.Unsecured,
    value: '',
  },
  {
    category: NodifiEnumKindsPurchase.MotorVehicle,
    label: t(NodifiEnumKindsPurchase.MotorVehicle, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.MotorVehicle,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.BoatMoared, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.BoatMoared,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.Jetski, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.Jetski,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.CamperTrailer, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.CamperTrailer,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.HorseFloat, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.HorseFloat,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.LightTrailer, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.LightTrailer,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.Caravan, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.Caravan,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.MotorbikeRoadRegistered, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.Motorhome, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.Motorhome,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.TrailBikeUnregistered, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.TrailBikeUnregistered,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.MarineEngine, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.MarineEngine,
  },
  {
    category: NodifiEnumKindsPurchase.AgriculturalMachinery,
    label: t(NodifiEnumKindsPurchase.AgriculturalMachinery, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.AgriculturalMachinery,
  },
  {
    category: NodifiEnumKindsPurchase.HeavyVehicles,
    label: t(NodifiEnumKindsPurchase.Bus, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.Bus,
  },
  {
    category: NodifiEnumKindsPurchase.HeavyVehicles,
    label: t(NodifiEnumKindsPurchase.PrimeMover, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.PrimeMover,
  },
  {
    category: NodifiEnumKindsPurchase.HeavyVehicles,
    label: t(NodifiEnumKindsPurchase.TrailerTruck, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.TrailerTruck,
  },
  {
    category: NodifiEnumKindsPurchase.HeavyVehicles,
    label: t(NodifiEnumKindsPurchase.Crane, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.Crane,
  },
  {
    category: NodifiEnumKindsPurchase.HeavyVehicles,
    label: t(NodifiEnumKindsPurchase.RigidTruck45t, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.RigidTruck45t,
  },
  {
    category: NodifiEnumKindsPurchase.YellowGoods,
    label: t(NodifiEnumKindsPurchase.YellowGoods, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.YellowGoods,
  },
  {
    category: NodifiEnumKindsPurchase.OtherEquipment,
    label: t(NodifiEnumKindsPurchase.ComputerHardware, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.ComputerHardware,
  },
  {
    category: NodifiEnumKindsPurchase.OtherEquipment,
    label: t(NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc,
  },
  {
    category: NodifiEnumKindsPurchase.OtherEquipment,
    label: t(NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc,
  },
  {
    category: NodifiEnumKindsPurchase.OtherEquipment,
    label: t(NodifiEnumKindsPurchase.POSSystems, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.POSSystems,
  },
  {
    category: NodifiEnumKindsPurchase.OtherEquipment,
    label: t(NodifiEnumKindsPurchase.IndustrialPlantLathesEtc, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.IndustrialPlantLathesEtc,
  },
  {
    category: NodifiEnumKindsPurchase.OtherEquipment,
    label: t(NodifiEnumKindsPurchase.MedicalEquipment, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.MedicalEquipment,
  },
  {
    category: NodifiEnumKindsPurchase.OtherEquipment,
    label: t(NodifiEnumKindsPurchase.SolarEquipment, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.SolarEquipment,
  },
  {
    category: NodifiEnumKindsPurchase.OtherEquipment,
    label: t(NodifiEnumKindsPurchase.OtherNotListed, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.OtherNotListed,
  },
];

export const ConsumerLoanPurposeOptions = [
  {
    category: NodifiEnumValuesLoanType.Unsecured,
    label: NodifiEnumValuesLoanType.Unsecured,
    value: '',
  },
  {
    category: NodifiEnumKindsPurchase.MotorVehicle,
    label: t(NodifiEnumKindsPurchase.MotorVehicle, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.MotorVehicle,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.BoatMoared, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.BoatMoared,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.Jetski, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.Jetski,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.CamperTrailer, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.CamperTrailer,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.HorseFloat, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.HorseFloat,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.LightTrailer, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.LightTrailer,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.Caravan, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.Caravan,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.MotorbikeRoadRegistered, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.Motorhome, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.Motorhome,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.TrailBikeUnregistered, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.TrailBikeUnregistered,
  },
  {
    category: NodifiEnumKindsPurchase.LeisureGoods,
    label: t(NodifiEnumKindsPurchase.MarineEngine, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.MarineEngine,
  },
  {
    category: NodifiEnumKindsPurchase.OtherEquipment,
    label: t(NodifiEnumKindsPurchase.OtherNotListed, { ns: 'kinds' }),
    value: NodifiEnumKindsPurchase.OtherNotListed,
  },
];
