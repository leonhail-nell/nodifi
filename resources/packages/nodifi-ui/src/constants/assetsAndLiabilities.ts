import { t } from '@nodifi/i18n';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability, TypeOfNodifiEnumKindsLiability } from '@nodifi/types';
import { AccordionSelectorItem } from '../components';

export type AssetsAndLiabilitiesTypeSelectorValue =
  | {
      kind: string;
      subtitle?: string;
      type: undefined;
    }
  | {
      kind: string;
      type: Extract<TypeOfAssetsAndLiabilityFormTypes, 'AssetForm'>;
      subtitle?: string;
    }
  | {
      kind: string;
      type: Extract<TypeOfAssetsAndLiabilityFormTypes, 'LiabilityForm'>;
      subtitle?: string;
    }
  | {
      kind: string;
      liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-9' | '13-10' | '13-11'>;
      type: Extract<TypeOfAssetsAndLiabilityFormTypes, 'AssetAndLiabilityForm'>;
      subtitle?: string;
    }
  | {
      kind: string;
      liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-21'>;
      type: Extract<TypeOfAssetsAndLiabilityFormTypes, 'MortgageOwnerOccupiedForm'>;
      subtitle?: string;
    }
  | {
      kind: string;
      liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-19' | '13-20'>;
      type: Extract<TypeOfAssetsAndLiabilityFormTypes, 'PropertyInvestmentForm'>;
      subtitle?: string;
    };

const AssetsAndLiabilitiesFormTypes = {
  AssetForm: 'AssetForm',
  LiabilityForm: 'LiabilityForm',
  AssetAndLiabilityForm: 'AssetAndLiabilityForm',
  MortgageOwnerOccupiedForm: 'MortgageOwnerOccupiedForm',
  PropertyInvestmentForm: 'PropertyInvestmentForm',
} as const;

export type TypeOfAssetsAndLiabilityFormTypes =
  (typeof AssetsAndLiabilitiesFormTypes)[keyof typeof AssetsAndLiabilitiesFormTypes];

export const MAX_LIABILITIES = 50;

// TODO: Add to translation file
export const vehicleTypeOptions = [
  {
    label: 'Prime Mover',
    value: NodifiEnumKindsAsset.PrimeMover,
  },
  {
    label: 'Rigid Truck',
    value: NodifiEnumKindsAsset.RigidTruck45t,
  },
  {
    label: 'Trailer Truck',
    value: NodifiEnumKindsAsset.TrailerTruck,
  },
  {
    label: 'Bus',
    value: NodifiEnumKindsAsset.Bus,
  },
  {
    label: 'Crane',
    value: NodifiEnumKindsAsset.Crane,
  },
];

// TODO: Add to translation file
export const machineryTypeOptions = [
  {
    label: 'Agricultural Machinery',
    value: NodifiEnumKindsAsset.AgriculturalMachinery,
  },
  {
    label: 'Yellow Goods',
    value: NodifiEnumKindsAsset.YellowGoods,
  },
];

// TODO: Add to translation file
export const equipmentTypeOptions = [
  {
    label: 'Industrial Plant Lathes Etc',
    value: NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
  },
  {
    label: 'Material Handling',
    value: NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
  },
  {
    label: 'Medical Equipment',
    value: NodifiEnumKindsAsset.MedicalEquipment,
  },
  {
    label: 'Office Equipment',
    value: NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
  },
  {
    label: 'Computer Hardware',
    value: NodifiEnumKindsAsset.ComputerHardware,
  },
  {
    label: 'POS Systems',
    value: NodifiEnumKindsAsset.POSSystems,
  },
  {
    label: 'Solar Equipment',
    value: NodifiEnumKindsAsset.SolarEquipment,
  },
  {
    label: 'Other Not Listed',
    value: NodifiEnumKindsAsset.OtherNotListed,
  },
];

export const subtitleMap = (kind?: string) => {
  switch (kind) {
    case NodifiEnumKindsAsset.BusinessAccount:
      return [
        t(NodifiEnumKindsAsset.CashInBank, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.BusinessAccount, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.PersonalAccount:
      return [
        t(NodifiEnumKindsAsset.CashInBank, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.PersonalAccount, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.TermDeposit:
      return [
        t(NodifiEnumKindsAsset.CashInBank, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.TermDeposit, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.BusinessEquity:
      return [
        t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.BusinessEquity, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.GoodwillOfBusiness:
      return [
        t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.GoodwillOfBusiness, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.ManagedFunds:
      return [
        t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.ManagedFunds, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.Shares:
      return [
        t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.Shares, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.Superannuation:
      return [
        t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.Superannuation, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.HomeContents:
      return t(NodifiEnumKindsAsset.HomeContents, { ns: 'kinds' });
    case NodifiEnumKindsAsset.PropertyOwnerOccupied:
    case NodifiEnumKindsLiability.MortgageOwnerOccupied:
      return t(NodifiEnumKindsAsset.PropertyOwnerOccupied, { ns: 'kinds' });
    case NodifiEnumKindsAsset.PropertyInvestment:
    case NodifiEnumKindsAsset.InvestmentProperty:
    case NodifiEnumKindsLiability.MortgageInvestment:
      return [t(NodifiEnumKindsAsset.PropertyInvestment, { ns: 'kinds' }), 'Investment Property'].join(' - ');
    case NodifiEnumKindsAsset.Stock:
      return [
        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.Stock, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.ToolsOfTrade:
      return [
        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.ToolsOfTrade, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.MotorVehicle:
    case NodifiEnumKindsLiability.CarLoan:
      return t(NodifiEnumKindsAsset.VehicleMotor, { ns: 'kinds' });
    case NodifiEnumKindsAsset.Boat:
      return [
        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.Boat, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.CamperTrailer:
      return [
        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.CamperTrailer, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.Caravan:
      return [
        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.Caravan, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.MotorBike:
      return [
        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.MotorBike, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.OtherVehicle:
      return [t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }), 'Other'].join(' - ');
    case NodifiEnumKindsAsset.Jetski:
      return [
        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.Jetski, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.MotorHome:
      return [
        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.MotorHome, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.LightTrailer:
      return [
        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.LightTrailer, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.HorseFloat:
      return [
        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.HorseFloat, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.AgriculturalMachinery:
      return [
        t(NodifiEnumKindsAsset.Machinery, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.AgriculturalMachinery, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.YellowGoods:
      return [
        t(NodifiEnumKindsAsset.Machinery, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.YellowGoods, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.IndustrialPlantLathesEtc:
      return [
        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.IndustrialPlantLathesEtc, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc:
      return [
        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc:
      return [
        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.ComputerHardware:
      return [
        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.ComputerHardware, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.POSSystems:
      return [
        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.POSSystems, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.SolarEquipment:
      return [
        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.SolarEquipment, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.OtherNotListed:
      return [
        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.OtherNotListed, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.PrimeMover:
      return [
        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.PrimeMover, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.RigidTruck45t:
      return [
        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.RigidTruck45t, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.TrailerTruck:
      return [
        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.TrailerTruck, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.Bus:
      return [
        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.Bus, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsAsset.Crane:
      return [
        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
        t(NodifiEnumKindsAsset.Crane, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.NovatedLease:
      return t(NodifiEnumKindsAsset.VehicleMotor, { ns: 'kinds' });
    case NodifiEnumKindsLiability.CreditCard:
      return [
        t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.CreditCard, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.FuelCard:
      return [
        t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.FuelCard, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.LineOfCreditUnsecured:
      return [
        t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.LineOfCreditUnsecured, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.Overdraft:
      return [
        t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.Overdraft, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.StoreCard:
      return [
        t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.StoreCard, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.InterestFreeNoncard:
      return [
        t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.InterestFreeNoncard, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.LoanAsGuarantor:
      return [
        t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.LoanAsGuarantor, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.OtherLoan:
      return [
        t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.OtherLoan, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.PayDayLoan:
      return [
        t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.PayDayLoan, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.UnsecuredPersonalLoan:
      return [
        t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.UnsecuredPersonalLoan, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.HECSHELP:
      return [
        t(NodifiEnumKindsLiability.HECSHELP, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.OtherLiability, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.OutstandingTaxation:
      return [
        t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.OutstandingTaxation, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.OtherLiability:
      return [
        t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.OtherLiability, { ns: 'kinds' }),
      ].join(' - ');
    case NodifiEnumKindsLiability.BuyNowPayLater:
      return [
        t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
        t(NodifiEnumKindsLiability.BuyNowPayLater, { ns: 'kinds' }),
      ].join(' - ');
    default:
      return '';
  }
};

export const AssetsAndLiabilitiesTypes: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>[] = [
  {
    id: 'asset',
    label: 'Asset',
    value: {
      kind: NodifiEnumKindsAsset.Asset,
      type: undefined,
    },
    children: [
      {
        id: 'cash-in-bank',
        label: 'Cash in Bank',
        value: {
          kind: NodifiEnumKindsAsset.CashInBank,
          type: undefined,
        },
        children: [
          {
            id: 'business-account',
            label: 'Business Account',
            value: {
              kind: NodifiEnumKindsAsset.BusinessAccount,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.BusinessAccount),
            },
          },
          {
            id: 'personal-account',
            label: 'Personal Account',
            value: {
              kind: NodifiEnumKindsAsset.PersonalAccount,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.PersonalAccount),
            },
          },
          {
            id: 'term-deposit',
            label: 'Term Deposit',
            value: {
              kind: NodifiEnumKindsAsset.TermDeposit,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.TermDeposit),
            },
          },
        ],
      },
      {
        id: 'home-contents',
        label: 'Home Contents',
        value: {
          kind: NodifiEnumKindsAsset.HomeContents,
          type: AssetsAndLiabilitiesFormTypes.AssetForm,
          subtitle: subtitleMap(NodifiEnumKindsAsset.HomeContents),
        },
      },
      {
        id: 'other-investment',
        label: 'Other Investment',
        value: {
          kind: NodifiEnumKindsAsset.OtherInvestment,
          type: undefined,
        },
        children: [
          {
            id: 'business-equity',
            label: 'Business Equity',
            value: {
              kind: NodifiEnumKindsAsset.BusinessEquity,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.BusinessEquity),
            },
          },
          {
            id: 'goodwill-of-business',
            label: 'Goodwill of Business',
            value: {
              kind: NodifiEnumKindsAsset.GoodwillOfBusiness,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.GoodwillOfBusiness),
            },
          },
          {
            id: 'managed-funds',
            label: 'Managed Funds',
            value: {
              kind: NodifiEnumKindsAsset.ManagedFunds,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.ManagedFunds),
            },
          },
          {
            id: 'shares',
            label: 'Shares',
            value: {
              kind: NodifiEnumKindsAsset.Shares,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.Shares),
            },
          },
          {
            id: 'superannuation',
            label: 'Superannuation',
            value: {
              kind: NodifiEnumKindsAsset.Superannuation,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.Superannuation),
            },
          },
        ],
      },
      {
        id: 'property-owner-occupied',
        label: 'Property - Owner Occupied',
        value: {
          kind: NodifiEnumKindsAsset.PropertyOwnerOccupied,
          type: AssetsAndLiabilitiesFormTypes.MortgageOwnerOccupiedForm,
          subtitle: subtitleMap(NodifiEnumKindsAsset.PropertyOwnerOccupied),
        },
      },
      {
        id: 'property-investment',
        label: 'Property - Investment',
        value: {
          kind: NodifiEnumKindsAsset.PropertyInvestment,
          type: AssetsAndLiabilitiesFormTypes.PropertyInvestmentForm,
          subtitle: subtitleMap(NodifiEnumKindsAsset.PropertyInvestment),
        },
      },
      {
        id: 'stock-and-equipment',
        label: 'Stock & Equipment',
        value: {
          kind: NodifiEnumKindsAsset.StockEquipment,
          type: undefined,
        },
        children: [
          {
            id: 'stock',
            label: 'Stock',
            value: {
              kind: NodifiEnumKindsAsset.Stock,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.Stock),
            },
          },
          {
            id: 'tools-of-trade',
            label: 'Tools of Trade',
            value: {
              kind: NodifiEnumKindsAsset.ToolsOfTrade,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.ToolsOfTrade),
            },
          },
        ],
      },
      {
        id: 'vehicle-motor',
        label: 'Vehicle - Motor',
        value: {
          kind: NodifiEnumKindsAsset.MotorVehicle,
          type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
          subtitle: subtitleMap(NodifiEnumKindsAsset.MotorVehicle),
        },
      },
      {
        id: 'vehicle-other',
        label: 'Vehicle - Other',
        value: {
          kind: NodifiEnumKindsAsset.VehicleOther,
          type: undefined,
        },
        children: [
          {
            id: 'boat',
            label: 'Boat',
            value: {
              kind: NodifiEnumKindsAsset.Boat,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.Boat),
            },
          },
          {
            id: 'camper-trailer',
            label: 'Camper Trailer',
            value: {
              kind: NodifiEnumKindsAsset.CamperTrailer,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.CamperTrailer),
            },
          },
          {
            id: 'caravan',
            label: 'Caravan',
            value: {
              kind: NodifiEnumKindsAsset.Caravan,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.Caravan),
            },
          },
          {
            id: 'motorbike',
            label: 'Motor Bike',
            value: {
              kind: NodifiEnumKindsAsset.MotorBike,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.MotorBike),
            },
          },
          {
            id: 'other-vehicle',
            label: 'Other Vehicle',
            value: {
              kind: NodifiEnumKindsAsset.OtherVehicle,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.OtherVehicle),
            },
          },
          {
            id: 'jetski',
            label: 'Jetski',
            value: {
              kind: NodifiEnumKindsAsset.Jetski,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.Jetski),
            },
          },
          {
            id: 'motor-home',
            label: 'Motor Home',
            value: {
              kind: NodifiEnumKindsAsset.MotorHome,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.MotorHome),
            },
          },
          {
            id: 'light-trailer',
            label: 'Light Trailer',
            value: {
              kind: NodifiEnumKindsAsset.LightTrailer,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.LightTrailer),
            },
          },
          {
            id: 'horse-float',
            label: 'Horse Float',
            value: {
              kind: NodifiEnumKindsAsset.HorseFloat,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.HorseFloat),
            },
          },
        ],
      },
      {
        id: 'machinery',
        label: 'Machinery',
        value: {
          kind: NodifiEnumKindsAsset.Machinery,
          type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
        },
        children: [
          {
            id: 'agricultural-machinery',
            label: 'Agricultural Machinery',
            value: {
              kind: NodifiEnumKindsAsset.AgriculturalMachinery,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.AgriculturalMachinery),
            },
          },
          {
            id: 'yellows-goods',
            label: 'Yellow Goods',
            value: {
              kind: NodifiEnumKindsAsset.YellowGoods,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.YellowGoods),
            },
          },
        ],
      },
      {
        id: 'equipment',
        label: 'Equipment',
        value: {
          kind: NodifiEnumKindsAsset.Equipment,
          type: undefined,
        },
        children: [
          {
            id: 'industrial-plant',
            label: 'Industrial Plant',
            value: {
              kind: NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.IndustrialPlantLathesEtc),
            },
          },
          {
            id: 'material-handling',
            label: 'Material Handling',
            value: {
              kind: NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc),
            },
          },
          {
            id: 'office-equipment',
            label: 'Office Equipment',
            value: {
              kind: NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc),
            },
          },
          {
            id: 'computer-hardware',
            label: 'Computer Hardware',
            value: {
              kind: NodifiEnumKindsAsset.ComputerHardware,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.ComputerHardware),
            },
          },
          {
            id: 'pos-systems',
            label: 'POS Systems',
            value: {
              kind: NodifiEnumKindsAsset.POSSystems,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.POSSystems),
            },
          },
          {
            id: 'solar-equipment',
            label: 'Solar Equipment',
            value: {
              kind: NodifiEnumKindsAsset.SolarEquipment,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.SolarEquipment),
            },
          },
          {
            id: 'other',
            label: 'Other',
            value: {
              kind: NodifiEnumKindsAsset.OtherNotListed,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.OtherNotListed),
            },
          },
        ],
      },
      {
        id: 'heavy-vehicles',
        label: 'Heavy Vehicles',
        value: {
          kind: NodifiEnumKindsAsset.HeavyVehicles,
          type: undefined,
        },
        children: [
          {
            id: 'prime-mover-asset',
            label: 'Prime Mover',
            value: {
              kind: NodifiEnumKindsAsset.PrimeMover,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.PrimeMover),
            },
          },
          {
            id: 'rigid-truck-asset',
            label: 'Rigid Truck (>4,5t)',
            value: {
              kind: NodifiEnumKindsAsset.RigidTruck45t,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.RigidTruck45t),
            },
          },
          {
            id: 'trailer-truck-asset',
            label: 'Trailer (Truck)',
            value: {
              kind: NodifiEnumKindsAsset.TrailerTruck,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.TrailerTruck),
            },
          },
          {
            id: 'bus-asset',
            label: 'Bus',
            value: {
              kind: NodifiEnumKindsAsset.Bus,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.Bus),
            },
          },
          {
            id: 'crane-asset',
            label: 'Crane',
            value: {
              kind: NodifiEnumKindsAsset.Crane,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsAsset.Crane),
            },
          },
        ],
      },
    ],
  },
  {
    id: 'secured-liability',
    label: 'Secured Liability',
    value: {
      kind: NodifiEnumKindsLiability.Liability,
      type: undefined,
    },
    children: [
      {
        id: 'loan-real-estate',
        label: 'Loan - Real Estate',
        value: {
          kind: NodifiEnumKindsLiability.LoanRealEstate,
          type: undefined,
        },
        children: [
          {
            id: 'line-of-credit-secured',
            label: 'Line of Credit - Secured',
            value: {
              kind: NodifiEnumKindsLiability.LineOfCreditSecured,
              type: undefined,
            },
            children: [
              {
                id: 'investment-property',
                label: 'Investment Property',
                value: {
                  kind: NodifiEnumKindsLiability.LineOfCreditSecured,
                  type: AssetsAndLiabilitiesFormTypes.PropertyInvestmentForm,
                  liability: NodifiEnumKindsLiability.LineOfCreditSecured,
                  subtitle: subtitleMap(NodifiEnumKindsLiability.LineOfCreditSecured),
                },
              },
            ],
          },
          {
            id: 'mortgage-investment',
            label: 'Mortgage - Investment',
            value: {
              kind: NodifiEnumKindsLiability.MortgageInvestment,
              type: AssetsAndLiabilitiesFormTypes.PropertyInvestmentForm,
              liability: NodifiEnumKindsLiability.MortgageInvestment,
              subtitle: subtitleMap(NodifiEnumKindsLiability.MortgageInvestment),
            },
          },
          {
            id: 'mortgage-owner-occupied',
            label: 'Mortgage - Owner Occupied',
            value: {
              kind: NodifiEnumKindsLiability.MortgageOwnerOccupied,
              type: AssetsAndLiabilitiesFormTypes.MortgageOwnerOccupiedForm,
              liability: NodifiEnumKindsLiability.MortgageOwnerOccupied,
              subtitle: subtitleMap(NodifiEnumKindsLiability.MortgageOwnerOccupied),
            },
          },
        ],
      },
      {
        id: 'loan-asset',
        label: 'Loan - Asset',
        value: {
          kind: NodifiEnumKindsLiability.LoanAsset,
          type: undefined,
        },
        children: [
          {
            id: 'novated-lease',
            label: 'Novated Lease',
            value: {
              kind: NodifiEnumKindsAsset.MotorVehicle,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              liability: NodifiEnumKindsLiability.NovatedLease,
              subtitle: subtitleMap(NodifiEnumKindsLiability.NovatedLease),
            },
          },
          {
            id: 'other-asset-loan',
            label: 'Other Asset Loan',
            value: {
              kind: NodifiEnumKindsLiability.OtherAssetLoan,
              type: undefined,
            },
            children: [
              {
                id: 'vehicle-other',
                label: 'Vehicle - Other',
                value: {
                  kind: NodifiEnumKindsAsset.VehicleOther,
                  type: undefined,
                },
                children: [
                  {
                    id: 'boat',
                    label: 'Boat',
                    value: {
                      kind: NodifiEnumKindsAsset.Boat,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.Boat),
                    },
                  },
                  {
                    id: 'camper-trailer',
                    label: 'Camper Trailer',
                    value: {
                      kind: NodifiEnumKindsAsset.CamperTrailer,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.CamperTrailer),
                    },
                  },
                  {
                    id: 'caravan',
                    label: 'Caravan',
                    value: {
                      kind: NodifiEnumKindsAsset.Caravan,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.Caravan),
                    },
                  },
                  {
                    id: 'motorbike',
                    label: 'Motor Bike',
                    value: {
                      kind: NodifiEnumKindsAsset.MotorBike,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.MotorBike),
                    },
                  },
                  {
                    id: 'other-vehicle',
                    label: 'Other Vehicle',
                    value: {
                      kind: NodifiEnumKindsAsset.OtherVehicle,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.OtherVehicle),
                    },
                  },
                  {
                    id: 'jetski',
                    label: 'Jetski',
                    value: {
                      kind: NodifiEnumKindsAsset.Jetski,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.Jetski),
                    },
                  },
                  {
                    id: 'motor-home',
                    label: 'Motor Home',
                    value: {
                      kind: NodifiEnumKindsAsset.MotorHome,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.MotorHome),
                    },
                  },
                  {
                    id: 'light-trailer',
                    label: 'Light Trailer',
                    value: {
                      kind: NodifiEnumKindsAsset.LightTrailer,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.LightTrailer),
                    },
                  },
                  {
                    id: 'horse-float',
                    label: 'Horse Float',
                    value: {
                      kind: NodifiEnumKindsAsset.HorseFloat,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.HorseFloat),
                    },
                  },
                ],
              },
              {
                id: 'stock-and-equipment',
                label: 'Stock & Equipment',
                value: {
                  kind: NodifiEnumKindsAsset.StockEquipment,
                  type: undefined,
                },
                children: [
                  {
                    id: 'industrial-plant',
                    label: 'Industrial Plant',
                    value: {
                      kind: NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.IndustrialPlantLathesEtc),
                    },
                  },
                  {
                    id: 'material-handling',
                    label: 'Material Handling',
                    value: {
                      kind: NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc),
                    },
                  },
                  {
                    id: 'office-equipment',
                    label: 'Office Equipment',
                    value: {
                      kind: NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc),
                    },
                  },
                  {
                    id: 'computer-hardware',
                    label: 'Computer Hardware',
                    value: {
                      kind: NodifiEnumKindsAsset.ComputerHardware,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.ComputerHardware),
                    },
                  },
                  {
                    id: 'pos-systems',
                    label: 'POS Systems',
                    value: {
                      kind: NodifiEnumKindsAsset.POSSystems,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.POSSystems),
                    },
                  },
                  {
                    id: 'solar-equipment',
                    label: 'Solar Equipment',
                    value: {
                      kind: NodifiEnumKindsAsset.SolarEquipment,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.SolarEquipment),
                    },
                  },
                  {
                    id: 'other',
                    label: 'Other',
                    value: {
                      kind: NodifiEnumKindsAsset.OtherNotListed,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.OtherNotListed),
                    },
                  },
                ],
              },
              {
                id: 'machinery',
                label: 'Machinery',
                value: {
                  kind: NodifiEnumKindsAsset.Machinery,
                  type: undefined,
                },
                children: [
                  {
                    id: 'agricultural-machinery',
                    label: 'Agricultural Machinery',
                    value: {
                      kind: NodifiEnumKindsAsset.AgriculturalMachinery,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.AgriculturalMachinery),
                    },
                  },
                  {
                    id: 'yellows-goods',
                    label: 'Yellow Goods',
                    value: {
                      kind: NodifiEnumKindsAsset.YellowGoods,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.YellowGoods),
                    },
                  },
                ],
              },
              {
                id: 'heavy-vehicles',
                label: 'Heavy Vehicles',
                value: {
                  kind: NodifiEnumKindsAsset.HeavyVehicles,
                  type: undefined,
                },
                children: [
                  {
                    id: 'prime-mover-liability',
                    label: 'Prime Mover',
                    value: {
                      kind: NodifiEnumKindsAsset.PrimeMover,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.PrimeMover),
                    },
                  },
                  {
                    id: 'rigid-truck-liability',
                    label: 'Rigid Truck (>4,5t)',
                    value: {
                      kind: NodifiEnumKindsAsset.RigidTruck45t,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.RigidTruck45t),
                    },
                  },
                  {
                    id: 'trailer-truck-liability',
                    label: 'Trailer (Truck)',
                    value: {
                      kind: NodifiEnumKindsAsset.TrailerTruck,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.TrailerTruck),
                    },
                  },
                  {
                    id: 'bus-liability',
                    label: 'Bus',
                    value: {
                      kind: NodifiEnumKindsAsset.Bus,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.Bus),
                    },
                  },
                  {
                    id: 'crane-liability',
                    label: 'Crane',
                    value: {
                      kind: NodifiEnumKindsAsset.Crane,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: subtitleMap(NodifiEnumKindsAsset.Crane),
                    },
                  },
                ],
              },
            ],
          },
          {
            id: 'car-loan',
            label: 'Car Loan',
            value: {
              kind: NodifiEnumKindsAsset.MotorVehicle,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              liability: NodifiEnumKindsLiability.CarLoan,
              subtitle: subtitleMap(NodifiEnumKindsLiability.CarLoan),
            },
          },
        ],
      },
    ],
  },
  {
    id: 'unsecured-liability',
    label: 'Unsecured Liability',
    value: {
      kind: NodifiEnumKindsLiability.Liability,
      type: undefined,
    },
    children: [
      {
        id: 'cards-and-credit',
        label: 'Cards & Credit',
        value: {
          kind: NodifiEnumKindsLiability.CardsCredit,
          type: undefined,
        },
        children: [
          {
            id: 'credit-card',
            label: 'Credit Card',
            value: {
              kind: NodifiEnumKindsLiability.CreditCard,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.CreditCard),
            },
          },
          {
            id: 'fuel-card',
            label: 'Fuel Card',
            value: {
              kind: NodifiEnumKindsLiability.FuelCard,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.FuelCard),
            },
          },
          {
            id: 'line-of-credit',
            label: 'Line of Credit - Unsecured',
            value: {
              kind: NodifiEnumKindsLiability.LineOfCreditUnsecured,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.LineOfCreditUnsecured),
            },
          },
          {
            id: 'overdraft',
            label: 'Overdraft',
            value: {
              kind: NodifiEnumKindsLiability.Overdraft,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.Overdraft),
            },
          },
          {
            id: 'store-card',
            label: 'Store Card',
            value: {
              kind: NodifiEnumKindsLiability.StoreCard,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.StoreCard),
            },
          },
          {
            id: 'buy-now-pay-later',
            label: 'Buy Now Pay Later',
            value: {
              kind: NodifiEnumKindsLiability.BuyNowPayLater,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.BuyNowPayLater),
            },
          },
        ],
      },
      {
        id: 'loan-other',
        label: 'Loan - Other',
        value: {
          kind: NodifiEnumKindsLiability.LoanOther,
          type: undefined,
        },
        children: [
          {
            id: 'interest-free-non-card',
            label: 'Interest-Free (non-card)',
            value: {
              kind: NodifiEnumKindsLiability.InterestFreeNoncard,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.InterestFreeNoncard),
            },
          },
          {
            id: 'loan-as-guarantor',
            label: 'Loan as Guarantor',
            value: {
              kind: NodifiEnumKindsLiability.LoanAsGuarantor,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.LoanAsGuarantor),
            },
          },
          {
            id: 'other-loan',
            label: 'Other Loan',
            value: {
              kind: NodifiEnumKindsLiability.OtherLoan,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.OtherLoan),
            },
          },
          {
            id: 'pay-day-loan',
            label: 'Pay-Day Loan',
            value: {
              kind: NodifiEnumKindsLiability.PayDayLoan,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.PayDayLoan),
            },
          },
          {
            id: 'unsecured-personal-loan',
            label: 'Unsecured Personal Loan',
            value: {
              kind: NodifiEnumKindsLiability.UnsecuredPersonalLoan,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.UnsecuredPersonalLoan),
            },
          },
        ],
      },
      {
        id: 'other-liability',
        label: 'Other Liability',
        value: {
          kind: NodifiEnumKindsLiability.LoanOther,
          type: undefined,
        },
        children: [
          {
            id: 'hecs-helps',
            label: 'HECS-HELP',
            value: {
              kind: NodifiEnumKindsLiability.HECSHELP,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.HECSHELP),
            },
          },
          {
            id: 'outstanding-taxation',
            label: 'Outstanding Taxation',
            value: {
              kind: NodifiEnumKindsLiability.OutstandingTaxation,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.OutstandingTaxation),
            },
          },
          {
            id: 'other-liability',
            label: 'Other Liability',
            value: {
              kind: NodifiEnumKindsLiability.OtherLiability,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: subtitleMap(NodifiEnumKindsLiability.OtherLiability),
            },
          },
        ],
      },
    ],
  },
];

export type ColumnConfig = {
  name: string;
  width: number;
  align: 'left' | 'center' | 'right';
};

export type KeyOfAssetsAndLiabilitiesTableColumnConfig = keyof typeof AssetsAndLiabilitiesTableColumnConfig;

export const AssetsAndLiabilitiesTableSections = {
  Property: 'Property',
  Vehicles: 'Vehicles',
  CashInBank: 'Cash in Bank',
  OtherInvestments: 'Other (Investments, Stock & Equipment)',
  CardsAndCredit: 'Cards & Credit',
  OtherLoans: 'Other Loans',
  OtherLiabilities: 'Other Liabilities',
  HomeContents: 'Home Contents',
} as const;

export type TypeOfAssetsAndLiabilitiesTableSections =
  (typeof AssetsAndLiabilitiesTableSections)[keyof typeof AssetsAndLiabilitiesTableSections];

export const AssetsAndLiabilitiesTableColumnConfig = {
  Details: {
    name: 'Details',
    width: 265,
    align: 'left',
  },
  Owners: {
    name: 'Owners',
    width: 110,
    align: 'left',
  },
  AssetValue: {
    name: 'Asset Value',
    width: 105,
    align: 'right',
  },
  Borrowed: {
    name: 'Borrowed',
    width: 105,
    align: 'right',
  },
  Owing: {
    name: 'Owing',
    width: 105,
    align: 'right',
  },
  Expenses: {
    name: 'Expense /month',
    width: 105,
    align: 'right',
  },
  Actions: {
    name: '',
    width: 50,
    align: 'center',
  },
} as const;

export const assetKinds = [
  NodifiEnumKindsAsset.OwnerOccupied,
  NodifiEnumKindsAsset.InvestmentProperty,
  NodifiEnumKindsAsset.VehicleMotor,
  NodifiEnumKindsAsset.MotorVehicle,
  NodifiEnumKindsAsset.Boat,
  NodifiEnumKindsAsset.CamperTrailer,
  NodifiEnumKindsAsset.Caravan,
  NodifiEnumKindsAsset.PrimeMover,
  NodifiEnumKindsAsset.MotorBike,
  NodifiEnumKindsAsset.OtherVehicle,
  NodifiEnumKindsAsset.Jetski,
  NodifiEnumKindsAsset.MotorHome,
  NodifiEnumKindsAsset.LightTrailer,
  NodifiEnumKindsAsset.HorseFloat,
  NodifiEnumKindsAsset.BusinessAccount,
  NodifiEnumKindsAsset.PersonalAccount,
  NodifiEnumKindsAsset.TermDeposit,
  NodifiEnumKindsAsset.ManagedFunds,
  NodifiEnumKindsAsset.Shares,
  NodifiEnumKindsAsset.BusinessEquity,
  NodifiEnumKindsAsset.GoodwillOfBusiness,
  NodifiEnumKindsAsset.Superannuation,
  NodifiEnumKindsAsset.Equipment,
  NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
  NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
  NodifiEnumKindsAsset.MedicalEquipment,
  NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
  NodifiEnumKindsAsset.ComputerHardware,
  NodifiEnumKindsAsset.POSSystems,
  NodifiEnumKindsAsset.SolarEquipment,
  NodifiEnumKindsAsset.OtherNotListed,
  NodifiEnumKindsAsset.Machinery,
  NodifiEnumKindsAsset.Stock,
  NodifiEnumKindsAsset.ToolsOfTrade,
  NodifiEnumKindsAsset.HomeContents,
  NodifiEnumKindsAsset.PrimeMover,
  NodifiEnumKindsAsset.RigidTruck45t,
  NodifiEnumKindsAsset.TrailerTruck,
  NodifiEnumKindsAsset.Bus,
  NodifiEnumKindsAsset.Crane,
  NodifiEnumKindsAsset.AgriculturalMachinery,
  NodifiEnumKindsAsset.YellowGoods,
  NodifiEnumKindsAsset.CashInBank,
  NodifiEnumKindsAsset.PersonalAccount,
  NodifiEnumKindsAsset.TermDeposit,
  NodifiEnumKindsAsset.HomeContents,
  NodifiEnumKindsAsset.StockEquipment,
  NodifiEnumKindsAsset.ToolsOfTrade,
];

export const owingKinds = [
  NodifiEnumKindsAsset.OwnerOccupied,
  NodifiEnumKindsAsset.InvestmentProperty,
  NodifiEnumKindsAsset.VehicleMotor,
  NodifiEnumKindsAsset.MotorVehicle,
  NodifiEnumKindsAsset.Boat,
  NodifiEnumKindsAsset.CamperTrailer,
  NodifiEnumKindsAsset.Caravan,
  NodifiEnumKindsAsset.PrimeMover,
  NodifiEnumKindsAsset.MotorBike,
  NodifiEnumKindsAsset.OtherVehicle,
  NodifiEnumKindsAsset.Jetski,
  NodifiEnumKindsAsset.MotorHome,
  NodifiEnumKindsAsset.LightTrailer,
  NodifiEnumKindsAsset.HorseFloat,
  NodifiEnumKindsAsset.Equipment,
  NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
  NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
  NodifiEnumKindsAsset.MedicalEquipment,
  NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
  NodifiEnumKindsAsset.ComputerHardware,
  NodifiEnumKindsAsset.POSSystems,
  NodifiEnumKindsAsset.SolarEquipment,
  NodifiEnumKindsAsset.OtherNotListed,
  NodifiEnumKindsAsset.Machinery,
  NodifiEnumKindsLiability.CreditCard,
  NodifiEnumKindsLiability.BuyNowPayLater,
  NodifiEnumKindsLiability.FuelCard,
  NodifiEnumKindsLiability.LineOfCreditUnsecured,
  NodifiEnumKindsLiability.Overdraft,
  NodifiEnumKindsLiability.StoreCard,
  NodifiEnumKindsLiability.InterestFreeNoncard,
  NodifiEnumKindsLiability.LoanAsGuarantor,
  NodifiEnumKindsLiability.OtherLoan,
  NodifiEnumKindsLiability.PayDayLoan,
  NodifiEnumKindsLiability.UnsecuredPersonalLoan,
  NodifiEnumKindsLiability.HECSHELP,
  NodifiEnumKindsLiability.OtherLiability,
  NodifiEnumKindsLiability.OutstandingTaxation,
  NodifiEnumKindsAsset.PrimeMover,
  NodifiEnumKindsAsset.RigidTruck45t,
  NodifiEnumKindsAsset.TrailerTruck,
  NodifiEnumKindsAsset.Bus,
  NodifiEnumKindsAsset.Crane,
  NodifiEnumKindsAsset.AgriculturalMachinery,
  NodifiEnumKindsAsset.YellowGoods,
  NodifiEnumKindsLiability.NovatedLease,
  NodifiEnumKindsLiability.CarLoan,
  NodifiEnumKindsLiability.OtherAssetLoan,
  NodifiEnumKindsLiability.MortgageInvestment,
  NodifiEnumKindsLiability.MortgageOwnerOccupied,
  NodifiEnumKindsLiability.LineOfCreditSecured,
];

export const borrowedKinds = [
  NodifiEnumKindsAsset.OwnerOccupied,
  NodifiEnumKindsAsset.InvestmentProperty,
  NodifiEnumKindsAsset.VehicleMotor,
  NodifiEnumKindsAsset.MotorVehicle,
  NodifiEnumKindsAsset.Boat,
  NodifiEnumKindsAsset.CamperTrailer,
  NodifiEnumKindsAsset.Caravan,
  NodifiEnumKindsAsset.PrimeMover,
  NodifiEnumKindsAsset.MotorBike,
  NodifiEnumKindsAsset.OtherVehicle,
  NodifiEnumKindsAsset.Jetski,
  NodifiEnumKindsAsset.MotorHome,
  NodifiEnumKindsAsset.LightTrailer,
  NodifiEnumKindsAsset.HorseFloat,
  NodifiEnumKindsAsset.Equipment,
  NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
  NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
  NodifiEnumKindsAsset.MedicalEquipment,
  NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
  NodifiEnumKindsAsset.ComputerHardware,
  NodifiEnumKindsAsset.POSSystems,
  NodifiEnumKindsAsset.SolarEquipment,
  NodifiEnumKindsAsset.OtherNotListed,
  NodifiEnumKindsLiability.CreditCard,
  NodifiEnumKindsLiability.BuyNowPayLater,
  NodifiEnumKindsLiability.FuelCard,
  NodifiEnumKindsLiability.LineOfCreditUnsecured,
  NodifiEnumKindsLiability.Overdraft,
  NodifiEnumKindsLiability.StoreCard,
  NodifiEnumKindsLiability.InterestFreeNoncard,
  NodifiEnumKindsLiability.LoanAsGuarantor,
  NodifiEnumKindsLiability.OtherLoan,
  NodifiEnumKindsLiability.PayDayLoan,
  NodifiEnumKindsLiability.UnsecuredPersonalLoan,
  NodifiEnumKindsLiability.OtherLiability,
  NodifiEnumKindsAsset.PrimeMover,
  NodifiEnumKindsAsset.RigidTruck45t,
  NodifiEnumKindsAsset.TrailerTruck,
  NodifiEnumKindsAsset.Bus,
  NodifiEnumKindsAsset.Crane,
  NodifiEnumKindsAsset.AgriculturalMachinery,
  NodifiEnumKindsAsset.YellowGoods,
  NodifiEnumKindsLiability.NovatedLease,
  NodifiEnumKindsLiability.CarLoan,
  NodifiEnumKindsLiability.OtherAssetLoan,
  NodifiEnumKindsLiability.MortgageInvestment,
  NodifiEnumKindsLiability.MortgageOwnerOccupied,
  NodifiEnumKindsLiability.LineOfCreditSecured,
];

export const monthlyExpenseKinds = [
  NodifiEnumKindsAsset.OwnerOccupied,
  NodifiEnumKindsAsset.InvestmentProperty,
  NodifiEnumKindsAsset.VehicleMotor,
  NodifiEnumKindsAsset.MotorVehicle,
  NodifiEnumKindsAsset.Boat,
  NodifiEnumKindsAsset.CamperTrailer,
  NodifiEnumKindsAsset.Caravan,
  NodifiEnumKindsAsset.PrimeMover,
  NodifiEnumKindsAsset.MotorBike,
  NodifiEnumKindsAsset.OtherVehicle,
  NodifiEnumKindsAsset.Jetski,
  NodifiEnumKindsAsset.MotorHome,
  NodifiEnumKindsAsset.LightTrailer,
  NodifiEnumKindsAsset.HorseFloat,
  NodifiEnumKindsAsset.Equipment,
  NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
  NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
  NodifiEnumKindsAsset.MedicalEquipment,
  NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
  NodifiEnumKindsAsset.ComputerHardware,
  NodifiEnumKindsAsset.POSSystems,
  NodifiEnumKindsAsset.SolarEquipment,
  NodifiEnumKindsAsset.OtherNotListed,
  NodifiEnumKindsAsset.Machinery,
  NodifiEnumKindsLiability.CreditCard,
  NodifiEnumKindsLiability.BuyNowPayLater,
  NodifiEnumKindsLiability.FuelCard,
  NodifiEnumKindsLiability.LineOfCreditUnsecured,
  NodifiEnumKindsLiability.Overdraft,
  NodifiEnumKindsLiability.StoreCard,
  NodifiEnumKindsLiability.InterestFreeNoncard,
  NodifiEnumKindsLiability.LoanAsGuarantor,
  NodifiEnumKindsLiability.OtherLoan,
  NodifiEnumKindsLiability.PayDayLoan,
  NodifiEnumKindsLiability.UnsecuredPersonalLoan,
  NodifiEnumKindsLiability.HECSHELP,
  NodifiEnumKindsLiability.OtherLiability,
  NodifiEnumKindsLiability.OutstandingTaxation,
  NodifiEnumKindsAsset.PrimeMover,
  NodifiEnumKindsAsset.RigidTruck45t,
  NodifiEnumKindsAsset.TrailerTruck,
  NodifiEnumKindsAsset.Bus,
  NodifiEnumKindsAsset.Crane,
  NodifiEnumKindsAsset.AgriculturalMachinery,
  NodifiEnumKindsAsset.YellowGoods,
  NodifiEnumKindsLiability.NovatedLease,
  NodifiEnumKindsLiability.CarLoan,
  NodifiEnumKindsLiability.OtherAssetLoan,
  NodifiEnumKindsLiability.MortgageInvestment,
  NodifiEnumKindsLiability.MortgageOwnerOccupied,
  NodifiEnumKindsLiability.LineOfCreditSecured,
];
