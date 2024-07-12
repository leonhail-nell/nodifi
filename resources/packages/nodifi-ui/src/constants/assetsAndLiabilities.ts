import { AccordionSelectorItem } from '@/components';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability, TypeOfNodifiEnumKindsLiability } from '@/types/enums';
import { t } from 'i18next';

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
              subtitle: [
                t(NodifiEnumKindsAsset.CashInBank, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.BusinessAccount, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'personal-account',
            label: 'Personal Account',
            value: {
              kind: NodifiEnumKindsAsset.PersonalAccount,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: [
                t(NodifiEnumKindsAsset.CashInBank, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.PersonalAccount, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'term-deposit',
            label: 'Term Deposit',
            value: {
              kind: NodifiEnumKindsAsset.TermDeposit,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: [
                t(NodifiEnumKindsAsset.CashInBank, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.TermDeposit, { ns: 'kinds' }),
              ].join(' - '),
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
          subtitle: t(NodifiEnumKindsAsset.HomeContents, { ns: 'kinds' }),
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
              subtitle: [
                t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.BusinessEquity, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'goodwill-of-business',
            label: 'Goodwill of Business',
            value: {
              kind: NodifiEnumKindsAsset.GoodwillOfBusiness,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: [
                t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.GoodwillOfBusiness, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'managed-funds',
            label: 'Managed Funds',
            value: {
              kind: NodifiEnumKindsAsset.ManagedFunds,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: [
                t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.ManagedFunds, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'shares',
            label: 'Shares',
            value: {
              kind: NodifiEnumKindsAsset.Shares,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: [
                t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.Shares, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'superannuation',
            label: 'Superannuation',
            value: {
              kind: NodifiEnumKindsAsset.Superannuation,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: [
                t(NodifiEnumKindsAsset.OtherInvestment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.Superannuation, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
        ],
      },
      {
        id: 'property-owner-occupied',
        label: 'Property - Owner Occupied',
        value: {
          kind: NodifiEnumKindsAsset.PropertyOwnerOccupied,
          subtitle: t(NodifiEnumKindsAsset.PropertyOwnerOccupied, { ns: 'kinds' }),
          type: AssetsAndLiabilitiesFormTypes.MortgageOwnerOccupiedForm,
        },
      },
      {
        id: 'property-investment',
        label: 'Property - Investment',
        value: {
          kind: NodifiEnumKindsAsset.PropertyInvestment,
          type: AssetsAndLiabilitiesFormTypes.PropertyInvestmentForm,
          subtitle: [t(NodifiEnumKindsAsset.PropertyInvestment, { ns: 'kinds' }), 'Investment Property'].join(' - '),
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
              subtitle: [
                t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.Stock, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'tools-of-trade',
            label: 'Tools of Trade',
            value: {
              kind: NodifiEnumKindsAsset.ToolsOfTrade,
              type: AssetsAndLiabilitiesFormTypes.AssetForm,
              subtitle: [
                t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.ToolsOfTrade, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
        ],
      },
      {
        id: 'vehicle-motor',
        label: 'Vehicle - Motor',
        value: {
          kind: NodifiEnumKindsAsset.VehicleMotor,
          type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
          subtitle: t(NodifiEnumKindsAsset.VehicleMotor, { ns: 'kinds' }),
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
              subtitle: [
                t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.Boat, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'camper-trailer',
            label: 'Camper Trailer',
            value: {
              kind: NodifiEnumKindsAsset.CamperTrailer,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.CamperTrailer, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'caravan',
            label: 'Caravan',
            value: {
              kind: NodifiEnumKindsAsset.Caravan,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.Caravan, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'motorbike',
            label: 'Motor Bike',
            value: {
              kind: NodifiEnumKindsAsset.MotorBike,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.MotorBike, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'other-vehicle',
            label: 'Other Vehicle',
            value: {
              kind: NodifiEnumKindsAsset.OtherVehicle,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }), 'Other'].join(' - '),
            },
          },
          {
            id: 'jetski',
            label: 'Jetski',
            value: {
              kind: NodifiEnumKindsAsset.Jetski,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.Jetski, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'motor-home',
            label: 'Motor Home',
            value: {
              kind: NodifiEnumKindsAsset.MotorHome,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.MotorHome, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'light-trailer',
            label: 'Light Trailer',
            value: {
              kind: NodifiEnumKindsAsset.LightTrailer,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.LightTrailer, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'horse-float',
            label: 'Horse Float',
            value: {
              kind: NodifiEnumKindsAsset.HorseFloat,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.HorseFloat, { ns: 'kinds' }),
              ].join(' - '),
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
              subtitle: [
                t(NodifiEnumKindsAsset.Machinery, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.AgriculturalMachinery, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'yellows-goods',
            label: 'Yellow Goods',
            value: {
              kind: NodifiEnumKindsAsset.YellowGoods,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.Machinery, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.YellowGoods, { ns: 'kinds' }),
              ].join(' - '),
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
              subtitle: [
                t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.IndustrialPlantLathesEtc, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'material-handling',
            label: 'Material Handling',
            value: {
              kind: NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'office-equipment',
            label: 'Office Equipment',
            value: {
              kind: NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'computer-hardware',
            label: 'Computer Hardware',
            value: {
              kind: NodifiEnumKindsAsset.ComputerHardware,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.ComputerHardware, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'pos-systems',
            label: 'POS Systems',
            value: {
              kind: NodifiEnumKindsAsset.POSSystems,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.ComputerHardware, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'solar-equipment',
            label: 'Solar Equipment',
            value: {
              kind: NodifiEnumKindsAsset.SolarEquipment,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.SolarEquipment, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'other',
            label: 'Other',
            value: {
              kind: NodifiEnumKindsAsset.OtherNotListed,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.OtherNotListed, { ns: 'kinds' }),
              ].join(' - '),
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
            id: 'prime-mover',
            label: 'Prime Mover',
            value: {
              kind: NodifiEnumKindsAsset.PrimeMover,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.PrimeMover, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'rigid-truck',
            label: 'Rigid Truck (>4,5t)',
            value: {
              kind: NodifiEnumKindsAsset.RigidTruck45t,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.RigidTruck45t, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'trailer-truck',
            label: 'Trailer (Truck)',
            value: {
              kind: NodifiEnumKindsAsset.TrailerTruck,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.TrailerTruck, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'bus',
            label: 'Bus',
            value: {
              kind: NodifiEnumKindsAsset.Bus,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.Bus, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'crane',
            label: 'Crane',
            value: {
              kind: NodifiEnumKindsAsset.Crane,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              subtitle: [
                t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.Crane, { ns: 'kinds' }),
              ].join(' - '),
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
                  kind: NodifiEnumKindsLiability.MortgageInvestment,
                  type: AssetsAndLiabilitiesFormTypes.PropertyInvestmentForm,
                  liability: NodifiEnumKindsLiability.MortgageInvestment,
                  subtitle: [
                    t(NodifiEnumKindsAsset.PropertyInvestment, { ns: 'kinds' }),
                    t(NodifiEnumKindsAsset.InvestmentProperty, { ns: 'kinds' }),
                  ].join(' - '),
                },
              },
              {
                id: 'owner-occupied',
                label: 'Owner Occupied',
                value: {
                  kind: NodifiEnumKindsLiability.MortgageOwnerOccupied,
                  type: AssetsAndLiabilitiesFormTypes.MortgageOwnerOccupiedForm,
                  liability: NodifiEnumKindsLiability.MortgageOwnerOccupied,
                  subtitle: t(NodifiEnumKindsAsset.PropertyOwnerOccupied, { ns: 'kinds' }),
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
              subtitle: [
                t(NodifiEnumKindsAsset.PropertyInvestment, { ns: 'kinds' }),
                t(NodifiEnumKindsAsset.InvestmentProperty, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'mortgage-owner-occupied',
            label: 'Mortgage - Owner Occupied',
            value: {
              kind: NodifiEnumKindsLiability.MortgageOwnerOccupied,
              type: AssetsAndLiabilitiesFormTypes.MortgageOwnerOccupiedForm,
              liability: NodifiEnumKindsLiability.MortgageOwnerOccupied,
              subtitle: ['Property', t(NodifiEnumKindsAsset.PropertyOwnerOccupied, { ns: 'kinds' })].join(' - '),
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
              kind: NodifiEnumKindsLiability.NovatedLease,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              liability: NodifiEnumKindsLiability.NovatedLease,
              subtitle: t(NodifiEnumKindsAsset.VehicleMotor, { ns: 'kinds' }),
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
                      subtitle: [
                        t(NodifiEnumKindsAsset.OtherVehicle, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.Boat, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'camper-trailer',
                    label: 'Camper Trailer',
                    value: {
                      kind: NodifiEnumKindsAsset.CamperTrailer,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.OtherVehicle, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.CamperTrailer, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'caravan',
                    label: 'Caravan',
                    value: {
                      kind: NodifiEnumKindsAsset.Caravan,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.OtherVehicle, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.Caravan, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'motorbike',
                    label: 'Motor Bike',
                    value: {
                      kind: NodifiEnumKindsAsset.MotorBike,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.MotorBike, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'other-vehicle',
                    label: 'Other Vehicle',
                    value: {
                      kind: NodifiEnumKindsAsset.OtherVehicle,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }), 'Other'].join(' - '),
                    },
                  },
                  {
                    id: 'jetski',
                    label: 'Jetski',
                    value: {
                      kind: NodifiEnumKindsAsset.Jetski,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.Jetski, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'motor-home',
                    label: 'Motor Home',
                    value: {
                      kind: NodifiEnumKindsAsset.MotorHome,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.MotorHome, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'light-trailer',
                    label: 'Light Trailer',
                    value: {
                      kind: NodifiEnumKindsAsset.LightTrailer,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.LightTrailer, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'horse-float',
                    label: 'Horse Float',
                    value: {
                      kind: NodifiEnumKindsAsset.HorseFloat,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.VehicleOther, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.HorseFloat, { ns: 'kinds' }),
                      ].join(' - '),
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
                      subtitle: [
                        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.IndustrialPlantLathesEtc, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'material-handling',
                    label: 'Material Handling',
                    value: {
                      kind: NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'office-equipment',
                    label: 'Office Equipment',
                    value: {
                      kind: NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'computer-hardware',
                    label: 'Computer Hardware',
                    value: {
                      kind: NodifiEnumKindsAsset.ComputerHardware,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.ComputerHardware, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'pos-systems',
                    label: 'POS Systems',
                    value: {
                      kind: NodifiEnumKindsAsset.POSSystems,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.POSSystems, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'solar-equipment',
                    label: 'Solar Equipment',
                    value: {
                      kind: NodifiEnumKindsAsset.SolarEquipment,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.SolarEquipment, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'other',
                    label: 'Other',
                    value: {
                      kind: NodifiEnumKindsAsset.OtherNotListed,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.StockEquipment, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.OtherNotListed, { ns: 'kinds' }),
                      ].join(' - '),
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
                      subtitle: [
                        t(NodifiEnumKindsAsset.Machinery, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.AgriculturalMachinery, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'yellows-goods',
                    label: 'Yellow Goods',
                    value: {
                      kind: NodifiEnumKindsAsset.YellowGoods,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.YellowGoods, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.Machinery, { ns: 'kinds' }),
                      ].join(' - '),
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
                    id: 'prime-mover',
                    label: 'Prime Mover',
                    value: {
                      kind: NodifiEnumKindsAsset.PrimeMover,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.PrimeMover, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'rigid-truck',
                    label: 'Rigid Truck (>4,5t)',
                    value: {
                      kind: NodifiEnumKindsAsset.RigidTruck45t,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.RigidTruck45t, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'trailer-truck',
                    label: 'Trailer (Truck)',
                    value: {
                      kind: NodifiEnumKindsAsset.TrailerTruck,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.TrailerTruck, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'bus',
                    label: 'Bus',
                    value: {
                      kind: NodifiEnumKindsAsset.Bus,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.Bus, { ns: 'kinds' }),
                      ].join(' - '),
                    },
                  },
                  {
                    id: 'crane',
                    label: 'Crane',
                    value: {
                      kind: NodifiEnumKindsAsset.Crane,
                      type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
                      liability: NodifiEnumKindsLiability.OtherAssetLoan,
                      subtitle: [
                        t(NodifiEnumKindsAsset.HeavyVehicles, { ns: 'kinds' }),
                        t(NodifiEnumKindsAsset.Crane, { ns: 'kinds' }),
                      ].join(' - '),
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
              kind: NodifiEnumKindsLiability.CarLoan,
              type: AssetsAndLiabilitiesFormTypes.AssetAndLiabilityForm,
              liability: NodifiEnumKindsLiability.CarLoan,
              subtitle: t(NodifiEnumKindsAsset.VehicleMotor, { ns: 'kinds' }),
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
              subtitle: [
                t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.CreditCard, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'fuel-card',
            label: 'Fuel Card',
            value: {
              kind: NodifiEnumKindsLiability.FuelCard,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.FuelCard, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'line-of-credit',
            label: 'Line of Credit - Unsecured',
            value: {
              kind: NodifiEnumKindsLiability.LineOfCreditUnsecured,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.LineOfCreditUnsecured, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'overdraft',
            label: 'Overdraft',
            value: {
              kind: NodifiEnumKindsLiability.Overdraft,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.Overdraft, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'store-card',
            label: 'Store Card',
            value: {
              kind: NodifiEnumKindsLiability.StoreCard,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.CardsCredit, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.StoreCard, { ns: 'kinds' }),
              ].join(' - '),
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
              subtitle: [
                t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.InterestFreeNoncard, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'loan-as-guarantor',
            label: 'Loan as Guarantor',
            value: {
              kind: NodifiEnumKindsLiability.LoanAsGuarantor,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.LoanAsGuarantor, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'other-loan',
            label: 'Other Loan',
            value: {
              kind: NodifiEnumKindsLiability.OtherLoan,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.OtherLoan, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'pay-day-loan',
            label: 'Pay-Day Loan',
            value: {
              kind: NodifiEnumKindsLiability.PayDayLoan,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.PayDayLoan, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'unsecured-personal-loan',
            label: 'Unsecured Personal Loan',
            value: {
              kind: NodifiEnumKindsLiability.UnsecuredPersonalLoan,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.UnsecuredPersonalLoan, { ns: 'kinds' }),
              ].join(' - '),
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
              subtitle: [
                t(NodifiEnumKindsLiability.HECSHELP, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.OtherLiability, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'outstanding-taxation',
            label: 'Outstanding Taxation',
            value: {
              kind: NodifiEnumKindsLiability.OutstandingTaxation,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.OutstandingTaxation, { ns: 'kinds' }),
              ].join(' - '),
            },
          },
          {
            id: 'other-liability',
            label: 'Other Liability',
            value: {
              kind: NodifiEnumKindsLiability.OtherLiability,
              type: AssetsAndLiabilitiesFormTypes.LiabilityForm,
              subtitle: [
                t(NodifiEnumKindsLiability.LoanOther, { ns: 'kinds' }),
                t(NodifiEnumKindsLiability.OtherLiability, { ns: 'kinds' }),
              ].join(' - '),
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

export const AssetsAndLiabilitiesTableColumnConfig = {
  Details: {
    name: 'Details',
    width: 275,
    align: 'left',
  },
  Owners: {
    name: 'Owners',
    width: 100,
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
