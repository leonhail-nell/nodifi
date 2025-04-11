import { type ApplicationConfiguration } from '@/Types';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability } from '@nodifi/types';

export const AssetRows = {
  Address: 'address',
  AssetValue: 'asset-value',
  FinancialInstitution: 'financial-institution',
  OtherInstitution: 'other-institution',
  DescriptionOther: 'description-other',
  YearOfManufacture: 'year-of-manufacture',
  Make: 'make',
  Model: 'model',
} as const;

export const LiabilityRows = {
  FinancialInstitution: 'financial-institution',
  OtherInstitution: 'other-institution',
  DescriptionOther: 'description-other',
  AmountFinanced: 'amount-financed',
  AmountOwing: 'amount-owing',
  ToBePaidOut: 'to-be-paid-out',
} as const;

export const ExpenseRows = {
  Total: 'total',
} as const;

export const AssetParent = {
  Property: 'Property',
  MotorVehicle: 'Motor Vehicle',
  LesiureAssets: 'Lesiure Assets',
  HeavyVehicles: 'Heavy Vehicles',
  CashInBank: 'Cash in Bank',
  Investments: 'Other Investments',
  Cards: 'Cards + Credit',
  OtherLoans: 'Other Unsecured Loans',
  StockEquipment: 'Stock & Equipment',
  OtherLiabilities: 'Other Liabilities',
  HomeContents: 'Home Contents',
} as const;

export const AssetParentRows = {
  Value: 'Total Asset Value',
  Borrowed: 'Total Borrowed',
  Owing: 'Total Owing',
} as const;

const PropertyRows = [
  AssetRows.Address,
  LiabilityRows.FinancialInstitution,
  LiabilityRows.OtherInstitution,
  AssetRows.AssetValue,
  LiabilityRows.AmountFinanced,
  LiabilityRows.AmountOwing,
  ExpenseRows.Total,
  LiabilityRows.ToBePaidOut,
];

const VehicleRows = [
  AssetRows.YearOfManufacture,
  AssetRows.Make,
  AssetRows.Model,
  AssetRows.DescriptionOther,
  AssetRows.AssetValue,
  LiabilityRows.AmountFinanced,
  LiabilityRows.AmountOwing,
  ExpenseRows.Total,
  LiabilityRows.ToBePaidOut,
  LiabilityRows.FinancialInstitution,
  LiabilityRows.OtherInstitution,
];

const CashInBankRows = [AssetRows.FinancialInstitution, AssetRows.OtherInstitution, AssetRows.AssetValue];

const OtherInvestmentRows = [
  AssetRows.DescriptionOther,
  LiabilityRows.FinancialInstitution,
  LiabilityRows.OtherInstitution,
  AssetRows.AssetValue,
];

const EquipmentRows = [
  AssetRows.DescriptionOther,
  LiabilityRows.FinancialInstitution,
  LiabilityRows.OtherInstitution,
  LiabilityRows.AmountFinanced,
  LiabilityRows.AmountOwing,
  ExpenseRows.Total,
  AssetRows.AssetValue,
];

const CardRows = [
  LiabilityRows.FinancialInstitution,
  LiabilityRows.OtherInstitution,
  LiabilityRows.AmountFinanced,
  LiabilityRows.AmountOwing,
  ExpenseRows.Total,
  LiabilityRows.ToBePaidOut,
];

const OtherLoanRows = [
  LiabilityRows.DescriptionOther,
  LiabilityRows.FinancialInstitution,
  LiabilityRows.OtherInstitution,
  LiabilityRows.AmountFinanced,
  LiabilityRows.AmountOwing,
  ExpenseRows.Total,
  LiabilityRows.ToBePaidOut,
];

const OtherLiabilityRows = [
  LiabilityRows.DescriptionOther,
  LiabilityRows.FinancialInstitution,
  LiabilityRows.OtherInstitution,
  LiabilityRows.AmountOwing,
  ExpenseRows.Total,
  LiabilityRows.ToBePaidOut,
];

export const AssetsConfiguration: ApplicationConfiguration = {
  [AssetParent.Property]: {
    rows: [AssetParentRows.Value, AssetParentRows.Owing, AssetParentRows.Borrowed],
    details: {
      [NodifiEnumKindsAsset.InvestmentProperty]: {
        rows: PropertyRows,
        details: [],
      },
      [NodifiEnumKindsAsset.OwnerOccupied]: {
        rows: PropertyRows,
        details: [],
      },
    },
  },
  [AssetParent.MotorVehicle]: {
    rows: [AssetParentRows.Value, AssetParentRows.Owing, AssetParentRows.Borrowed],
    details: {
      [NodifiEnumKindsAsset.MotorVehicle]: {
        rows: VehicleRows,
        details: [],
      },
    },
  },
  [AssetParent.LesiureAssets]: {
    rows: [AssetParentRows.Value, AssetParentRows.Borrowed, AssetParentRows.Owing],
    details: {
      [NodifiEnumKindsAsset.Boat]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.CamperTrailer]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.Caravan]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.MotorBike]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.OtherVehicle]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.Jetski]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.MotorHome]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.LightTrailer]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.HorseFloat]: {
        rows: VehicleRows,
        details: [],
      },
    },
  },
  [AssetParent.HeavyVehicles]: {
    rows: [AssetParentRows.Value, AssetParentRows.Borrowed, AssetParentRows.Owing],
    details: {
      [NodifiEnumKindsAsset.PrimeMover]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.RigidTruck45t]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.TrailerTruck]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.Bus]: {
        rows: VehicleRows,
        details: [],
      },
      [NodifiEnumKindsAsset.Crane]: {
        rows: VehicleRows,
        details: [],
      },
    },
  },
  [AssetParent.CashInBank]: {
    rows: [AssetParentRows.Value],
    details: {
      [NodifiEnumKindsAsset.BusinessAccount]: {
        rows: CashInBankRows,
        details: [],
      },
      [NodifiEnumKindsAsset.PersonalAccount]: {
        rows: CashInBankRows,
        details: [],
      },
      [NodifiEnumKindsAsset.TermDeposit]: {
        rows: CashInBankRows,
        details: [],
      },
    },
  },
  [AssetParent.Investments]: {
    rows: [AssetParentRows.Value],
    details: {
      [NodifiEnumKindsAsset.ManagedFunds]: {
        rows: OtherInvestmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.Shares]: {
        rows: OtherInvestmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.Superannuation]: {
        rows: OtherInvestmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.BusinessEquity]: {
        rows: OtherInvestmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.GoodwillOfBusiness]: {
        rows: OtherInvestmentRows,
        details: [],
      },
    },
  },
  [AssetParent.Cards]: {
    rows: [AssetParentRows.Owing, AssetParentRows.Borrowed],
    details: {
      [NodifiEnumKindsLiability.CreditCard]: {
        rows: CardRows,
        details: [],
      },
      [NodifiEnumKindsLiability.FuelCard]: {
        rows: CardRows,
        details: [],
      },
      [NodifiEnumKindsLiability.LineOfCreditUnsecured]: {
        rows: CardRows,
        details: [],
      },
      [NodifiEnumKindsLiability.Overdraft]: {
        rows: CardRows,
        details: [],
      },
      [NodifiEnumKindsLiability.StoreCard]: {
        rows: CardRows,
        details: [],
      },
    },
  },
  [AssetParent.OtherLoans]: {
    rows: [AssetParentRows.Owing, AssetParentRows.Borrowed],
    details: {
      [NodifiEnumKindsLiability.InterestFreeNoncard]: {
        rows: OtherLoanRows,
        details: [],
      },
      [NodifiEnumKindsLiability.LoanAsGuarantor]: {
        rows: OtherLoanRows,
        details: [],
      },
      [NodifiEnumKindsLiability.OtherLoan]: {
        rows: OtherLoanRows,
        details: [],
      },
      [NodifiEnumKindsLiability.PayDayLoan]: {
        rows: OtherLoanRows,
        details: [],
      },
      [NodifiEnumKindsLiability.UnsecuredPersonalLoan]: {
        rows: OtherLoanRows,
        details: [],
      },
    },
  },
  [AssetParent.StockEquipment]: {
    rows: [AssetParentRows.Value, AssetParentRows.Borrowed, AssetParentRows.Owing],
    details: {
      [NodifiEnumKindsAsset.IndustrialPlantLathesEtc]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.MedicalEquipment]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.ComputerHardware]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.POSSystems]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.SolarEquipment]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.OtherNotListed]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.Stock]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.ToolsOfTrade]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.AgriculturalMachinery]: {
        rows: EquipmentRows,
        details: [],
      },
      [NodifiEnumKindsAsset.YellowGoods]: {
        rows: EquipmentRows,
        details: [],
      },
    },
  },
  [AssetParent.OtherLiabilities]: {
    rows: [AssetParentRows.Owing],
    details: {
      [NodifiEnumKindsLiability.HECSHELP]: {
        rows: OtherLiabilityRows,
        details: [],
      },
      [NodifiEnumKindsLiability.OtherLiability]: {
        rows: OtherLiabilityRows,
        details: [],
      },
      [NodifiEnumKindsLiability.OutstandingTaxation]: {
        rows: OtherLiabilityRows,
        details: [],
      },
    },
  },
  [AssetParent.HomeContents]: {
    rows: [AssetParentRows.Value],
    details: {
      [NodifiEnumKindsAsset.HomeContents]: {
        rows: [AssetRows.AssetValue],
        details: [],
      },
    },
  },
};
