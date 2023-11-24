import type { TypeOfNodifiEnumValuesSaleType } from '@/Types';
import type { FunctionalComponent } from 'vue';
import type {
  KeyOfNodifiEnumValuesCondition,
  TypeOfNodifiEnumValuesCondition,
  TypeOfNodifiEnumValuesCreditStatus,
  TypeOfNodifiEnumValuesEmploymentJobStatus,
  TypeOfNodifiEnumValuesResidentialSituation,
} from '../enums';
import { LogoList, type LogoType } from './../../Services/logo';

export const Status = {
  completed: 'completed',
  upcoming: 'upcoming',
} as const;

export type StatusType = keyof typeof Status;

export type Step = {
  title: string;
  isValid: () => Promise<boolean>;
  component: FunctionalComponent;
  status: StatusType;
  next: () => void;
};

export const StepNames = {
  loanPurpose: 'loanPurpose',
  residential: 'residential',
  employment: 'employment',
  yourHistory: 'yourHistory',
  results: 'results',
  yourDetails: 'yourDetails',
} as const;

export type StepNamesType = keyof typeof StepNames;

export type StepperType = {
  [Key in StepNamesType]: Step;
};

const IconList = {
  bike: 'bike',
  bike_unregistered: 'bike_unregistered',
  camper_trailer: 'camper_trailer',
  jetski: 'jetski',
  boat_trailered: 'boat_trailered',
  motorhome: 'motorhome',
  boat_moored: 'boat_moored',
  other: 'other',
  caravan: 'caravan',
  boat: 'boat',
  car: 'car',
} as const;

export type IconType = keyof typeof IconList;

export type Option = { label: AssetTypeType; icon: IconType };

function isLogo(name: string): name is LogoType {
  return name in LogoList;
}

export function assetTypeToAssetTypeEnum(assetType: AssetTypeType) {
  switch (assetType) {
    case AssetType['Camper Trailer']:
      return AssetTypeEnum.CamperTrailer;
    case AssetType['Motor Home']:
      return AssetTypeEnum.MotorHome;
    case AssetType.Jetski:
      return AssetTypeEnum.Jetski;
    case AssetType.Trailered:
      return AssetTypeEnum.TraileredBoat;
    case AssetType.Moored:
      return AssetTypeEnum.MooredBoat;
    case AssetType.Registered:
      return AssetTypeEnum.RegisteredBike;
    case AssetType.Unregistered:
      return AssetTypeEnum.UnregisteredBike;
    case AssetType.Caravan:
      return AssetTypeEnum.Caravan;
    case AssetType.Car:
      return AssetTypeEnum.Car;
    case AssetType.Other:
      return AssetType.Other;
  }

  return AssetTypeEnum.Car;
}

export type AssetTypeEnumKeys =
  | 'Car'
  | 'RegisteredBike'
  | 'UnregisteredBike'
  | 'TraileredBoat'
  | 'MooredBoat'
  | 'Jetski'
  | 'Caravan'
  | 'CamperTrailer'
  | 'MotorHome'
  | 'Other';

export const AssetTypeEnum: Record<AssetTypeEnumKeys, App.Enums.Widget.AssetType> = {
  Car: 'Car',
  RegisteredBike: 'Registered Bike',
  UnregisteredBike: 'Unregistered Bike',
  TraileredBoat: 'Trailered Boat',
  MooredBoat: 'Moored Boat',
  Jetski: 'Jetski',
  Caravan: 'Caravan',
  CamperTrailer: 'Camper Trailer',
  MotorHome: 'Motor Home',
  Other: 'Other',
};

export type AssetTypeEnumType = keyof typeof AssetTypeEnum;

export const AssetType = {
  Car: 'Car',
  Bike: 'Bike',
  Boat: 'Boat',
  Caravan: 'Caravan',
  Other: 'Other',
  Registered: 'Registered',
  Unregistered: 'Unregistered',
  Trailered: 'Trailered',
  Moored: 'Moored',
  Jetski: 'Jetski',
  'Camper Trailer': 'Camper Trailer',
  'Motor Home': 'Motor Home',
} as const;

export type AssetTypeType = keyof typeof AssetType;

export const Condition: Record<KeyOfNodifiEnumValuesCondition, TypeOfNodifiEnumValuesCondition> = {
  New: 'New',
  Demo: 'Demo',
  Used: 'Used',
} as const;

export type ConditionType = keyof typeof Condition;

export type SaleTypeKeys = 'Dealer' | 'PrivateSale' | 'Refinance';

export const SaleType: Record<SaleTypeKeys, TypeOfNodifiEnumValuesSaleType> = {
  Dealer: 'Dealer',
  PrivateSale: 'Private Sale',
  Refinance: 'Refinance',
} as const;

export type SaleTypeType = keyof typeof SaleType;

export type ResidentialSituationKeys =
  | 'Boarder'
  | 'EmployerProvided'
  | 'LivingWithParents'
  | 'MortgageOwnerOccupied'
  | 'OwnOutright'
  | 'RenterAgent'
  | 'RenterPrivate';

export const ResidentialSituation: Record<ResidentialSituationKeys, TypeOfNodifiEnumValuesResidentialSituation> = {
  Boarder: 'Boarder',
  EmployerProvided: 'Employer Provided',
  LivingWithParents: 'Living With Parents',
  MortgageOwnerOccupied: 'Mortgage - Owner Occupied',
  OwnOutright: 'Own Outright',
  RenterAgent: 'Renter - Agent',
  RenterPrivate: 'Renter - Private',
} as const;

export type ResidentialSituationType = keyof typeof ResidentialSituation;

export const EmploymentType = {
  PAYG: 'PAYG',
  SelfEmployed: 'Self Employed',
  Other: 'Other',
} as const;

export const PayGEmploymentType: { [key: string]: TypeOfNodifiEnumValuesEmploymentJobStatus } = {
  FullTime: 'Full-Time',
  PartTime: 'Part-Time',
  Casual: 'Casual',
  Contract: 'Contract',
} as const;

export const SelfEmployedEmploymentType: { [key: string]: TypeOfNodifiEnumValuesEmploymentJobStatus } = {
  SoleTrader: 'Self-Employed - Sole-Trader',
  Company: 'Self-Employed - Company',
  Other: 'Self-Employed - Other',
} as const;

export type CreditStatusKeys = 'NoInfringements' | 'PaidInfringements' | 'UnpaidInfringements';

export const CreditStatus: Record<CreditStatusKeys, TypeOfNodifiEnumValuesCreditStatus> = {
  NoInfringements: 'No Infringements',
  PaidInfringements: 'Paid Infringements',
  UnpaidInfringements: 'Unpaid Infringements',
} as const;

export type CreditStatusType = keyof typeof CreditStatus;

export const BinaryQuestion = {
  Yes: 'Yes',
  No: 'No',
} as const;

export const LoanTerms = [
  {
    label: '1 Year',
    value: 1,
  },
  {
    label: '2 Years',
    value: 2,
  },
  {
    label: '3 Years',
    value: 3,
  },
  {
    label: '4 Years',
    value: 4,
  },
  {
    label: '5 Years',
    value: 5,
  },
  {
    label: '6 Years',
    value: 6,
  },
  {
    label: '7 Years',
    value: 7,
  },
];

export type LoanTermsType = keyof typeof LoanTerms;

export type BinaryQuestionType = keyof typeof BinaryQuestion;

export { IconList, isLogo };
