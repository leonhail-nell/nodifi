import {
  EnumsQuoteAssetType,
  EnumsQuoteAssetTypeHeavyVehicle,
  EnumsQuoteAssetTypeLeisure,
  EnumsQuoteAssetTypeOtherEquipment,
  EnumsQuoteElectricVehicle,
  EnumsQuoteTermRequested,
  NodifiEnumValuesCondition,
  NodifiEnumValuesCreditStatus,
  NodifiEnumValuesEmploymentJobStatus,
  NodifiEnumValuesResidentialSituation,
  NodifiEnumValuesSaleType,
  TypeOfEnumsQuoteAssetType,
  TypeOfEnumsQuoteAssetTypeHeavyVehicle,
  TypeOfEnumsQuoteAssetTypeLeisure,
  TypeOfEnumsQuoteAssetTypeOtherEquipment,
} from '@nodifi/types';

export const assetTypeOptions = [
  {
    label: 'Motor Vehicle',
    value: EnumsQuoteAssetType.MotorVehicle,
  },
  {
    label: 'Leisure Goods',
    value: EnumsQuoteAssetType.LeisureGoods,
  },
  {
    label: 'Heavy Vehicles',
    value: EnumsQuoteAssetType.HeavyVehicles,
  },
  {
    label: 'Agricultural Machinery',
    value: EnumsQuoteAssetType.AgriculturalMachinery,
  },
  {
    label: 'Yellow Goods',
    value: EnumsQuoteAssetType.YellowGoods,
  },
  {
    label: 'Other Equipment',
    value: EnumsQuoteAssetType.OtherEquipment,
  },
];

export const leisureGoodsSubtypeOptions: { label: string; value: TypeOfEnumsQuoteAssetTypeLeisure }[] = [
  {
    label: 'Boat (Moored)',
    value: EnumsQuoteAssetTypeLeisure.BoatMoored,
  },
  {
    label: 'Boat (Trailered)',
    value: EnumsQuoteAssetTypeLeisure.BoatTrailered,
  },
  {
    label: 'Camper Trailer',
    value: EnumsQuoteAssetTypeLeisure.CamperTrailer,
  },
  {
    label: 'Caravan',
    value: EnumsQuoteAssetTypeLeisure.Caravan,
  },
  {
    label: 'Jetski',
    value: EnumsQuoteAssetTypeLeisure.Jetski,
  },
  {
    label: 'Horse Float',
    value: EnumsQuoteAssetTypeLeisure.HorseFloat,
  },
  {
    label: 'Motorbike',
    value: EnumsQuoteAssetTypeLeisure.MotorbikeRoadRegistered,
  },
  {
    label: 'Trail Bike',
    value: EnumsQuoteAssetTypeLeisure.TrailBikeUnregistered,
  },
  {
    label: 'Motorhome',
    value: EnumsQuoteAssetTypeLeisure.MotorHome,
  },
  {
    label: 'Light Trailer',
    value: EnumsQuoteAssetTypeLeisure.LightTrailer,
  },
  {
    label: 'Marine Engine',
    value: EnumsQuoteAssetTypeLeisure.MarineEngine,
  },
];

export const heavyVehicleSubtypeOptions: { label: string; value: TypeOfEnumsQuoteAssetTypeHeavyVehicle }[] = [
  {
    label: 'Bus',
    value: EnumsQuoteAssetTypeHeavyVehicle.Bus,
  },
  {
    label: 'Crane',
    value: EnumsQuoteAssetTypeHeavyVehicle.Crane,
  },
  {
    label: 'Prime Mover',
    value: EnumsQuoteAssetTypeHeavyVehicle.PrimeMover,
  },
  {
    label: 'Rigid Truck (> 4.5t)',
    value: EnumsQuoteAssetTypeHeavyVehicle.RigidTruck45t,
  },
  {
    label: 'Trailer (Truck)',
    value: EnumsQuoteAssetTypeHeavyVehicle.TrailerTruck,
  },
];

export const otherEquipmentSubtypeOptions: { label: string; value: TypeOfEnumsQuoteAssetTypeOtherEquipment }[] = [
  {
    label: 'Computer Hardware',
    value: EnumsQuoteAssetTypeOtherEquipment.ComputerHardware,
  },
  {
    label: 'Industrial Plant (Lathes etc.)',
    value: EnumsQuoteAssetTypeOtherEquipment.IndustrialPlantLathesEtc,
  },
  {
    label: 'Material Handling (Fork Lifts etc.)',
    value: EnumsQuoteAssetTypeOtherEquipment.MaterialHandlingForkLiftsEtc,
  },
  {
    label: 'Medical Equipment',
    value: EnumsQuoteAssetTypeOtherEquipment.MedicalEquipment,
  },
  {
    label: 'Office Equipment (Copiers etc.)',
    value: EnumsQuoteAssetTypeOtherEquipment.OfficeEquipmentCopiersEtc,
  },
  {
    label: 'Other (Not Listed)',
    value: EnumsQuoteAssetTypeOtherEquipment.OtherNotListed,
  },
  {
    label: 'POS Systems',
    value: EnumsQuoteAssetTypeOtherEquipment.POSSystems,
  },
  {
    label: 'Solar Equipment',
    value: EnumsQuoteAssetTypeOtherEquipment.SolarEquipment,
  },
];

export const vendorTypeOptions = [
  {
    label: 'Dealer',
    value: NodifiEnumValuesSaleType.Dealer,
  },
  {
    label: 'Private Sale',
    value: NodifiEnumValuesSaleType.PrivateSale,
  },
  {
    label: 'Refinance',
    value: NodifiEnumValuesSaleType.Refinance,
  },
];

export const assetConditionOptions = [
  {
    label: 'New',
    value: NodifiEnumValuesCondition.New,
  },
  {
    label: 'Used',
    value: NodifiEnumValuesCondition.Used,
  },
] as const;

export const employmentTypeOptions = [
  {
    value: NodifiEnumValuesEmploymentJobStatus.FullTime,
    label: NodifiEnumValuesEmploymentJobStatus.FullTime,
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.PartTime,
    label: NodifiEnumValuesEmploymentJobStatus.PartTime,
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.Casual,
    label: NodifiEnumValuesEmploymentJobStatus.Casual,
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.Contract,
    label: NodifiEnumValuesEmploymentJobStatus.Contract,
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader,
    label: NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader,
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany,
    label: NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany,
  },
];

export const employmentTypeCommercialOptions = [
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader,
    label: NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader,
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany,
    label: NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany,
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedOther,
    label: NodifiEnumValuesEmploymentJobStatus.SelfEmployedOther,
  },
];

export const residentialStatusOptions = [
  {
    value: NodifiEnumValuesResidentialSituation.Boarder,
    label: NodifiEnumValuesResidentialSituation.Boarder,
  },
  {
    value: NodifiEnumValuesResidentialSituation.EmployerProvided,
    label: NodifiEnumValuesResidentialSituation.EmployerProvided,
  },
  {
    value: NodifiEnumValuesResidentialSituation.LivingWithParents,
    label: NodifiEnumValuesResidentialSituation.LivingWithParents,
  },
  {
    value: NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied,
    label: NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied,
  },
  {
    value: NodifiEnumValuesResidentialSituation.OwnOutright,
    label: NodifiEnumValuesResidentialSituation.OwnOutright,
  },
  {
    value: NodifiEnumValuesResidentialSituation.RenterAgent,
    label: NodifiEnumValuesResidentialSituation.RenterAgent,
  },
  {
    value: NodifiEnumValuesResidentialSituation.RenterPrivate,
    label: NodifiEnumValuesResidentialSituation.RenterPrivate,
  },
];

export const creditHistoryOptions = [
  {
    label: 'None',
    value: NodifiEnumValuesCreditStatus.NoInfringements,
  },
  {
    label: 'Paid',
    value: NodifiEnumValuesCreditStatus.PaidInfringements,
  },
  {
    label: 'Unpaid',
    value: NodifiEnumValuesCreditStatus.UnpaidInfringements,
  },
];

export const getAssetSubtypeOptions = (assetType: TypeOfEnumsQuoteAssetType) => {
  if (assetType === EnumsQuoteAssetType.LeisureGoods) return leisureGoodsSubtypeOptions;
  if (assetType === EnumsQuoteAssetType.HeavyVehicles) return heavyVehicleSubtypeOptions;
  if (assetType === EnumsQuoteAssetType.OtherEquipment) return otherEquipmentSubtypeOptions;
  else return [];
};

export const subtypeOptions = {
  [EnumsQuoteAssetType.LeisureGoods]: [
    {
      label: 'Boat (Moored)',
      value: EnumsQuoteAssetTypeLeisure.BoatMoored,
    },
    {
      label: 'Boat (Trailered)',
      value: EnumsQuoteAssetTypeLeisure.BoatTrailered,
    },
    {
      label: 'Camper Trailer',
      value: EnumsQuoteAssetTypeLeisure.CamperTrailer,
    },
    {
      label: 'Caravan',
      value: EnumsQuoteAssetTypeLeisure.Caravan,
    },
    {
      label: 'Jetski',
      value: EnumsQuoteAssetTypeLeisure.Jetski,
    },
    {
      label: 'Horse Float',
      value: EnumsQuoteAssetTypeLeisure.HorseFloat,
    },
    {
      label: 'Motorbike',
      value: EnumsQuoteAssetTypeLeisure.MotorbikeRoadRegistered,
    },
    {
      label: 'Trail Bike',
      value: EnumsQuoteAssetTypeLeisure.TrailBikeUnregistered,
    },
    {
      label: 'Motorhome',
      value: EnumsQuoteAssetTypeLeisure.MotorHome,
    },
    {
      label: 'Light Trailer',
      value: EnumsQuoteAssetTypeLeisure.LightTrailer,
    },
    {
      label: 'Marine Engine',
      value: EnumsQuoteAssetTypeLeisure.MarineEngine,
    },
  ],
  [EnumsQuoteAssetType.HeavyVehicles]: [
    {
      label: 'Bus',
      value: EnumsQuoteAssetTypeHeavyVehicle.Bus,
    },
    {
      label: 'Crane',
      value: EnumsQuoteAssetTypeHeavyVehicle.Crane,
    },
    {
      label: 'Prime Mover',
      value: EnumsQuoteAssetTypeHeavyVehicle.PrimeMover,
    },
    {
      label: 'Rigid Truck (> 4.5t)',
      value: EnumsQuoteAssetTypeHeavyVehicle.RigidTruck45t,
    },
    {
      label: 'Trailer (Truck)',
      value: EnumsQuoteAssetTypeHeavyVehicle.TrailerTruck,
    },
  ],
  [EnumsQuoteAssetType.OtherEquipment]: [
    {
      label: 'Computer Hardware',
      value: EnumsQuoteAssetTypeOtherEquipment.ComputerHardware,
    },
    {
      label: 'Industrial Plant (Lathes etc.)',
      value: EnumsQuoteAssetTypeOtherEquipment.IndustrialPlantLathesEtc,
    },
    {
      label: 'Material Handling (Fork Lifts etc.)',
      value: EnumsQuoteAssetTypeOtherEquipment.MaterialHandlingForkLiftsEtc,
    },
    {
      label: 'Medical Equipment',
      value: EnumsQuoteAssetTypeOtherEquipment.MedicalEquipment,
    },
    {
      label: 'Office Equipment (Copiers etc.)',
      value: EnumsQuoteAssetTypeOtherEquipment.OfficeEquipmentCopiersEtc,
    },
    {
      label: 'Other (Not Listed)',
      value: EnumsQuoteAssetTypeOtherEquipment.OtherNotListed,
    },
    {
      label: 'POS Systems',
      value: EnumsQuoteAssetTypeOtherEquipment.POSSystems,
    },
    {
      label: 'Solar Equipment',
      value: EnumsQuoteAssetTypeOtherEquipment.SolarEquipment,
    },
  ],
};

export const BalloonMethods = {
  percent: '%',
  dollar: '$',
} as const;

export const BrokerageMethods = {
  percent: '%',
  dollar: '$',
  preferredRate: 'preferredRate',
} as const;

export type KeyOfBrokerageMethods = keyof typeof BrokerageMethods;
export type TypeOfBrokerageMethods = (typeof BrokerageMethods)[KeyOfBrokerageMethods];

export const QuoteType = {
  business: 'business',
  personal: 'personal',
} as const;

export const loanPurposeOptions = [
  {
    label: 'Consumer Asset Finance',
    value: QuoteType.personal,
  },
  {
    label: 'Chattel Mortgage / SSA',
    value: QuoteType.business,
  },
] as const;

export type QuoteTypeType = keyof typeof QuoteType;

export const LoanTermOptions = [
  { label: '12', value: EnumsQuoteTermRequested.TERM_12_MONTHS },
  { label: '24', value: EnumsQuoteTermRequested.TERM_24_MONTHS },
  { label: '36', value: EnumsQuoteTermRequested.TERM_36_MONTHS },
  { label: '48', value: EnumsQuoteTermRequested.TERM_48_MONTHS },
  { label: '60', value: EnumsQuoteTermRequested.TERM_60_MONTHS },
  { label: '72', value: EnumsQuoteTermRequested.TERM_72_MONTHS },
  { label: '84', value: EnumsQuoteTermRequested.TERM_84_MONTHS },
] as const;

export const tableRowNumberValue: string[] = ['repayments', 'customerRate', 'balloon', 'totalCommission'] as const;

export const electricVehicleOptions = [
  {
    label: 'No',
    value: EnumsQuoteElectricVehicle.No,
  },
  {
    label: 'Full Electric',
    value: EnumsQuoteElectricVehicle.FullElectric,
  },
  {
    label: 'PHEV',
    value: EnumsQuoteElectricVehicle.PHEV,
  },
];

export const CalculatorProductTypes = {
  consumer: 'consumer',
  commercial: 'commercial',
} as const;
