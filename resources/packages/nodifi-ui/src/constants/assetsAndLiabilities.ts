import { AccordionSelectorItem } from '@/components';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability } from '@/types/enums';

export type AssetsAndLiabilitiesTypeSelectorValue = {
  category: string;
  kind: string;
  parentKind: string;
  secured?: boolean;
};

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
      category: NodifiEnumKindsAsset.Asset,
      kind: NodifiEnumKindsAsset.Asset,
      parentKind: NodifiEnumKindsAsset.Asset,
    },
    children: [
      {
        id: 'cash-in-bank',
        label: 'Cash in Bank',
        value: {
          category: NodifiEnumKindsAsset.Asset,
          kind: NodifiEnumKindsAsset.CashInBank,
          parentKind: NodifiEnumKindsAsset.CashInBank,
        },
        children: [
          {
            id: 'business-account',
            label: 'Business Account',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.BusinessAccount,
              parentKind: NodifiEnumKindsAsset.CashInBank,
            },
          },
          {
            id: 'personal-account',
            label: 'Personal Account',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.PersonalAccount,
              parentKind: NodifiEnumKindsAsset.CashInBank,
            },
          },
          {
            id: 'term-deposit',
            label: 'Term Deposit',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.TermDeposit,
              parentKind: NodifiEnumKindsAsset.CashInBank,
            },
          },
        ],
      },
      {
        id: 'home-contents',
        label: 'Home Contents',
        value: {
          category: NodifiEnumKindsAsset.Asset,
          kind: NodifiEnumKindsAsset.HomeContents,
          parentKind: NodifiEnumKindsAsset.HomeContents,
        },
      },
      {
        id: 'other-investment',
        label: 'Other Investment',
        value: {
          category: NodifiEnumKindsAsset.Asset,
          kind: NodifiEnumKindsAsset.OtherInvestment,
          parentKind: NodifiEnumKindsAsset.OtherInvestment,
        },
        children: [
          {
            id: 'business-equity',
            label: 'Business Equity',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.BusinessEquity,
              parentKind: NodifiEnumKindsAsset.OtherInvestment,
            },
          },
          {
            id: 'goodwill-of-business',
            label: 'Goodwill of Business',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.GoodwillOfBusiness,
              parentKind: NodifiEnumKindsAsset.OtherInvestment,
            },
          },
          {
            id: 'managed-funds',
            label: 'Managed Funds',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.ManagedFunds,
              parentKind: NodifiEnumKindsAsset.OtherInvestment,
            },
          },
          {
            id: 'shares',
            label: 'Shares',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.Shares,
              parentKind: NodifiEnumKindsAsset.OtherInvestment,
            },
          },
          {
            id: 'superannuation',
            label: 'Superannuation',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.Superannuation,
              parentKind: NodifiEnumKindsAsset.OtherInvestment,
            },
          },
        ],
      },
      // {
      //   id: 'property-owner-occupied',
      //   label: 'Property - Owner Occupied',
      //   value: {
      //     category: NodifiEnumKindsAsset.Asset,
      //     kind: NodifiEnumKindsAsset.PropertyOwnerOccupied,
      //     parentKind: NodifiEnumKindsAsset.PropertyOwnerOccupied,
      //   },
      // },
      // {
      //   id: 'property-investment',
      //   label: 'Property - Investment',
      //   value: {
      //     category: NodifiEnumKindsAsset.Asset,
      //     kind: NodifiEnumKindsAsset.PropertyInvestment,
      //     parentKind: NodifiEnumKindsAsset.PropertyInvestment,
      //   },
      // },
      {
        id: 'stock-and-equipment',
        label: 'Stock & Equipment',
        value: {
          category: NodifiEnumKindsAsset.Asset,
          kind: NodifiEnumKindsAsset.StockEquipment,
          parentKind: NodifiEnumKindsAsset.StockEquipment,
        },
        children: [
          {
            id: 'stock',
            label: 'Stock',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.Stock,
              parentKind: NodifiEnumKindsAsset.StockEquipment,
            },
          },
          {
            id: 'tools-of-trade',
            label: 'Tools of Trade',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.ToolsOfTrade,
              parentKind: NodifiEnumKindsAsset.StockEquipment,
            },
          },
        ],
      },
      {
        id: 'vehicle-motor',
        label: 'Vehicle - Motor',
        value: {
          category: NodifiEnumKindsAsset.Asset,
          kind: NodifiEnumKindsAsset.VehicleMotor,
          parentKind: NodifiEnumKindsAsset.VehicleMotor,
        },
      },
      {
        id: 'vehicle-other',
        label: 'Vehicle - Other',
        value: {
          category: NodifiEnumKindsAsset.Asset,
          kind: NodifiEnumKindsAsset.VehicleOther,
          parentKind: NodifiEnumKindsAsset.VehicleOther,
        },
        children: [
          {
            id: 'boat',
            label: 'Boat',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.Boat,
              parentKind: NodifiEnumKindsAsset.VehicleOther,
            },
          },
          {
            id: 'camper-trailer',
            label: 'Camper Trailer',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.CamperTrailer,
              parentKind: NodifiEnumKindsAsset.VehicleOther,
            },
          },
          {
            id: 'caravan',
            label: 'Caravan',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.Caravan,
              parentKind: NodifiEnumKindsAsset.VehicleOther,
            },
          },
          {
            id: 'motorbike',
            label: 'Motor Bike',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.MotorBike,
              parentKind: NodifiEnumKindsAsset.VehicleOther,
            },
          },
          {
            id: 'other-vehicle',
            label: 'Other Vehicle',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.OtherVehicle,
              parentKind: NodifiEnumKindsAsset.VehicleOther,
            },
          },
          {
            id: 'jetski',
            label: 'Jetski',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.Jetski,
              parentKind: NodifiEnumKindsAsset.VehicleOther,
            },
          },
          {
            id: 'motor-home',
            label: 'Motor Home',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.MotorHome,
              parentKind: NodifiEnumKindsAsset.VehicleOther,
            },
          },
          {
            id: 'light-trailer',
            label: 'Light Trailer',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.LightTrailer,
              parentKind: NodifiEnumKindsAsset.VehicleOther,
            },
          },
          {
            id: 'horse-float',
            label: 'Horse Float',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.HorseFloat,
              parentKind: NodifiEnumKindsAsset.VehicleOther,
            },
          },
        ],
      },
      {
        id: 'machinery',
        label: 'Machinery',
        value: {
          category: NodifiEnumKindsAsset.Asset,
          kind: NodifiEnumKindsAsset.Machinery,
          parentKind: NodifiEnumKindsAsset.Machinery,
          secured: true,
        },
        children: [
          {
            id: 'agricultural-machinery',
            label: 'Agricultural Machinery',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.AgriculturalMachinery,
              parentKind: NodifiEnumKindsAsset.Machinery,
              secured: true,
            },
          },
          {
            id: 'yellows-goods',
            label: 'Yellow Goods',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.YellowGoods,
              parentKind: NodifiEnumKindsAsset.Machinery,
              secured: true,
            },
          },
        ],
      },
      {
        id: 'equipment',
        label: 'Equipment',
        value: {
          category: NodifiEnumKindsAsset.Asset,
          kind: NodifiEnumKindsAsset.Equipment,
          parentKind: NodifiEnumKindsAsset.Equipment,
          secured: true,
        },
        children: [
          {
            id: 'industrial-plant',
            label: 'Industrial Plant',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
              parentKind: NodifiEnumKindsAsset.StockEquipment,
            },
          },
          {
            id: 'material-handling',
            label: 'Material Handling',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
              parentKind: NodifiEnumKindsAsset.StockEquipment,
            },
          },
          {
            id: 'office-equipment',
            label: 'Office Equipment',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
              parentKind: NodifiEnumKindsAsset.StockEquipment,
            },
          },
          {
            id: 'computer-hardware',
            label: 'Computer Hardware',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.ComputerHardware,
              parentKind: NodifiEnumKindsAsset.StockEquipment,
            },
          },
          {
            id: 'pos-systems',
            label: 'POS Systems',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.POSSystems,
              parentKind: NodifiEnumKindsAsset.StockEquipment,
            },
          },
          {
            id: 'solar-equipment',
            label: 'Solar Equipment',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.SolarEquipment,
              parentKind: NodifiEnumKindsAsset.StockEquipment,
            },
          },
          {
            id: 'other',
            label: 'Other',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.OtherNotListed,
              parentKind: NodifiEnumKindsAsset.StockEquipment,
            },
          },
        ],
      },
      {
        id: 'heavy-vehicles',
        label: 'Heavy Vehicles',
        value: {
          category: NodifiEnumKindsAsset.Asset,
          kind: NodifiEnumKindsAsset.HeavyVehicles,
          parentKind: NodifiEnumKindsAsset.VehicleOther,
        },
        children: [
          {
            id: 'prime-mover',
            label: 'Prime Mover',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.PrimeMover,
              parentKind: NodifiEnumKindsAsset.HeavyVehicles,
            },
          },
          {
            id: 'rigid-truck',
            label: 'Rigid Truck (>4,5t)',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.RigidTruck45t,
              parentKind: NodifiEnumKindsAsset.HeavyVehicles,
            },
          },
          {
            id: 'trailer-truck',
            label: 'Trailer (Truck)',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.TrailerTruck,
              parentKind: NodifiEnumKindsAsset.HeavyVehicles,
            },
          },
          {
            id: 'bus',
            label: 'Bus',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.Bus,
              parentKind: NodifiEnumKindsAsset.HeavyVehicles,
            },
          },
          {
            id: 'crane',
            label: 'Crane',
            value: {
              category: NodifiEnumKindsAsset.Asset,
              kind: NodifiEnumKindsAsset.Crane,
              parentKind: NodifiEnumKindsAsset.HeavyVehicles,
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
      category: NodifiEnumKindsLiability.Liability,
      kind: NodifiEnumKindsLiability.Liability,
      parentKind: NodifiEnumKindsLiability.Liability,
      secured: true,
    },
    children: [
      {
        id: 'loan-real-estate',
        label: 'Loan - Real Estate',
        value: {
          category: NodifiEnumKindsLiability.Liability,
          kind: NodifiEnumKindsLiability.LoanRealEstate,
          parentKind: NodifiEnumKindsLiability.LoanRealEstate,
          secured: true,
        },
        children: [
          {
            id: 'line-of-credit-secured',
            label: 'Line of Credit - Secured',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.LineOfCreditSecured,
              parentKind: NodifiEnumKindsLiability.LoanRealEstate,
              secured: true,
            },
            children: [
              {
                id: 'investment-property',
                label: 'Investment Property',
                value: {
                  category: NodifiEnumKindsLiability.Liability,
                  kind: NodifiEnumKindsLiability.MortgageInvestment,
                  parentKind: NodifiEnumKindsLiability.LineOfCreditSecured,
                  secured: true,
                },
              },
              {
                id: 'owner-occupied',
                label: 'Owner Occupied',
                value: {
                  category: NodifiEnumKindsLiability.Liability,
                  kind: NodifiEnumKindsLiability.MortgageOwnerOccupied,
                  parentKind: NodifiEnumKindsLiability.LineOfCreditSecured,
                  secured: true,
                },
              },
            ],
          },
          {
            id: 'mortgage-investment',
            label: 'Mortgage - Investment',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.MortgageInvestment,
              parentKind: NodifiEnumKindsLiability.LoanRealEstate,
              secured: true,
            },
          },
          {
            id: 'mortgage-owner-occupied',
            label: 'Mortgage - Investment',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.MortgageOwnerOccupied,
              parentKind: NodifiEnumKindsLiability.LoanRealEstate,
              secured: true,
            },
          },
        ],
      },
      {
        id: 'loan-asset',
        label: 'Loan - Asset',
        value: {
          category: NodifiEnumKindsLiability.Liability,
          kind: NodifiEnumKindsLiability.LoanAsset,
          parentKind: NodifiEnumKindsLiability.LoanRealEstate,
          secured: true,
        },
        children: [
          {
            id: 'novated-lease',
            label: 'Novated Lease',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.NovatedLease,
              parentKind: NodifiEnumKindsLiability.LoanAsset,
              secured: true,
            },
          },
          {
            id: 'other-asset-loan',
            label: 'Other Asset Loan',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.OtherAssetLoan,
              parentKind: NodifiEnumKindsLiability.LoanAsset,
              secured: true,
            },
            children: [
              {
                id: 'vehicle-other',
                label: 'Vehicle - Other',
                value: {
                  category: NodifiEnumKindsLiability.Liability,
                  kind: NodifiEnumKindsAsset.OtherVehicle,
                  parentKind: NodifiEnumKindsLiability.OtherAssetLoan,
                  secured: true,
                },
                children: [
                  {
                    id: 'boat',
                    label: 'Boat',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.Boat,
                      parentKind: NodifiEnumKindsAsset.OtherVehicle,
                      secured: true,
                    },
                  },
                  {
                    id: 'camper-trailer',
                    label: 'Camper Trailer',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.CamperTrailer,
                      parentKind: NodifiEnumKindsAsset.OtherVehicle,
                      secured: true,
                    },
                  },
                  {
                    id: 'caravan',
                    label: 'Caravan',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.Caravan,
                      parentKind: NodifiEnumKindsAsset.OtherVehicle,
                      secured: true,
                    },
                  },
                  {
                    id: 'motorbike',
                    label: 'Motor Bike',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.MotorBike,
                      parentKind: NodifiEnumKindsAsset.OtherVehicle,
                      secured: true,
                    },
                  },
                  {
                    id: 'other-vehicle',
                    label: 'Other Vehicle',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.OtherVehicle,
                      parentKind: NodifiEnumKindsAsset.OtherVehicle,
                      secured: true,
                    },
                  },
                  {
                    id: 'jetski',
                    label: 'Jetski',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.Jetski,
                      parentKind: NodifiEnumKindsAsset.OtherVehicle,
                      secured: true,
                    },
                  },
                  {
                    id: 'motor-home',
                    label: 'Motor Home',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.MotorHome,
                      parentKind: NodifiEnumKindsAsset.OtherVehicle,
                      secured: true,
                    },
                  },
                  {
                    id: 'light-trailer',
                    label: 'Light Trailer',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.LightTrailer,
                      parentKind: NodifiEnumKindsAsset.OtherVehicle,
                      secured: true,
                    },
                  },
                  {
                    id: 'horse-float',
                    label: 'Horse Float',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.HorseFloat,
                      parentKind: NodifiEnumKindsAsset.OtherVehicle,
                      secured: true,
                    },
                  },
                ],
              },
              {
                id: 'stock-and-equipment',
                label: 'Stock & Equipment',
                value: {
                  category: NodifiEnumKindsLiability.Liability,
                  kind: NodifiEnumKindsAsset.StockEquipment,
                  parentKind: NodifiEnumKindsAsset.StockEquipment,
                  secured: true,
                },
                children: [
                  {
                    id: 'industrial-plant',
                    label: 'Industrial Plant',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
                      parentKind: NodifiEnumKindsAsset.StockEquipment,
                      secured: true,
                    },
                  },
                  {
                    id: 'material-handling',
                    label: 'Material Handling',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
                      parentKind: NodifiEnumKindsAsset.StockEquipment,
                      secured: true,
                    },
                  },
                  {
                    id: 'office-equipment',
                    label: 'Office Equipment',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
                      parentKind: NodifiEnumKindsAsset.StockEquipment,
                      secured: true,
                    },
                  },
                  {
                    id: 'computer-hardware',
                    label: 'Computer Hardware',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.ComputerHardware,
                      parentKind: NodifiEnumKindsAsset.StockEquipment,
                      secured: true,
                    },
                  },
                  {
                    id: 'pos-systems',
                    label: 'POS Systems',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.POSSystems,
                      parentKind: NodifiEnumKindsAsset.StockEquipment,
                      secured: true,
                    },
                  },
                  {
                    id: 'solar-equipment',
                    label: 'Solar Equipment',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.SolarEquipment,
                      parentKind: NodifiEnumKindsAsset.StockEquipment,
                      secured: true,
                    },
                  },
                  {
                    id: 'other',
                    label: 'Other',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.OtherNotListed,
                      parentKind: NodifiEnumKindsAsset.StockEquipment,
                      secured: true,
                    },
                  },
                ],
              },
              {
                id: 'machinery',
                label: 'Machinery',
                value: {
                  category: NodifiEnumKindsLiability.Liability,
                  kind: NodifiEnumKindsAsset.Machinery,
                  parentKind: NodifiEnumKindsAsset.Machinery,
                  secured: true,
                },
                children: [
                  {
                    id: 'agricultural-machinery',
                    label: 'Agricultural Machinery',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.AgriculturalMachinery,
                      parentKind: NodifiEnumKindsAsset.Machinery,
                      secured: true,
                    },
                  },
                  {
                    id: 'yellows-goods',
                    label: 'Yellow Goods',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.YellowGoods,
                      parentKind: NodifiEnumKindsAsset.Machinery,
                      secured: true,
                    },
                  },
                ],
              },
              {
                id: 'heavy-vehicles',
                label: 'Heavy Vehicles',
                value: {
                  category: NodifiEnumKindsLiability.Liability,
                  kind: NodifiEnumKindsAsset.HeavyVehicles,
                  parentKind: NodifiEnumKindsAsset.VehicleOther,
                  secured: true,
                },
                children: [
                  {
                    id: 'prime-mover',
                    label: 'Prime Mover',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.PrimeMover,
                      parentKind: NodifiEnumKindsAsset.HeavyVehicles,
                      secured: true,
                    },
                  },
                  {
                    id: 'rigid-truck',
                    label: 'Rigid Truck (>4,5t)',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.RigidTruck45t,
                      parentKind: NodifiEnumKindsAsset.HeavyVehicles,
                      secured: true,
                    },
                  },
                  {
                    id: 'trailer-truck',
                    label: 'Trailer (Truck)',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.TrailerTruck,
                      parentKind: NodifiEnumKindsAsset.HeavyVehicles,
                      secured: true,
                    },
                  },
                  {
                    id: 'bus',
                    label: 'Bus',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.Bus,
                      parentKind: NodifiEnumKindsAsset.HeavyVehicles,
                      secured: true,
                    },
                  },
                  {
                    id: 'crane',
                    label: 'Crane',
                    value: {
                      category: NodifiEnumKindsLiability.Liability,
                      kind: NodifiEnumKindsAsset.Crane,
                      parentKind: NodifiEnumKindsAsset.HeavyVehicles,
                      secured: true,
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
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.CarLoan,
              parentKind: NodifiEnumKindsLiability.LoanAsset,
              secured: true,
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
      category: NodifiEnumKindsLiability.Liability,
      kind: NodifiEnumKindsLiability.Liability,
      parentKind: NodifiEnumKindsLiability.Liability,
      secured: false,
    },
    children: [
      {
        id: 'cards-and-credit',
        label: 'Cards & Credit',
        value: {
          category: NodifiEnumKindsLiability.Liability,
          kind: NodifiEnumKindsLiability.CardsCredit,
          parentKind: NodifiEnumKindsLiability.CardsCredit,
          secured: false,
        },
        children: [
          {
            id: 'credit-card',
            label: 'Credit Card',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.CreditCard,
              parentKind: NodifiEnumKindsLiability.CardsCredit,
              secured: false,
            },
          },
          {
            id: 'fuel-card',
            label: 'Fuel Card',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.FuelCard,
              parentKind: NodifiEnumKindsLiability.CardsCredit,
              secured: false,
            },
          },
          {
            id: 'line-of-credit',
            label: 'Line of Credit - Unsecured',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.LineOfCreditUnsecured,
              parentKind: NodifiEnumKindsLiability.CardsCredit,
              secured: false,
            },
          },
          {
            id: 'overdraft',
            label: 'Overdraft',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.Overdraft,
              parentKind: NodifiEnumKindsLiability.CardsCredit,
              secured: false,
            },
          },
          {
            id: 'store-card',
            label: 'Store Card',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.StoreCard,
              parentKind: NodifiEnumKindsLiability.CardsCredit,
              secured: false,
            },
          },
        ],
      },
      {
        id: 'loan-other',
        label: 'Loan - Other',
        value: {
          category: NodifiEnumKindsLiability.Liability,
          kind: NodifiEnumKindsLiability.LoanOther,
          parentKind: NodifiEnumKindsLiability.LoanOther,
          secured: false,
        },
        children: [
          {
            id: 'interest-free-non-card',
            label: 'Interest-Free (non-card)',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.InterestFreeNoncard,
              parentKind: NodifiEnumKindsLiability.LoanOther,
              secured: false,
            },
          },
          {
            id: 'loan-as-guarantor',
            label: 'Loan as Guarantor',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.LoanAsGuarantor,
              parentKind: NodifiEnumKindsLiability.LoanOther,
              secured: false,
            },
          },
          {
            id: 'other-loan',
            label: 'Other Loan',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.OtherLoan,
              parentKind: NodifiEnumKindsLiability.LoanOther,
              secured: false,
            },
          },
          {
            id: 'pay-day-loan',
            label: 'Pay-Day Loan',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.PayDayLoan,
              parentKind: NodifiEnumKindsLiability.LoanOther,
              secured: false,
            },
          },
          {
            id: 'unsecured-personal-loan',
            label: 'Unsecured Personal Loan',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.UnsecuredPersonalLoan,
              parentKind: NodifiEnumKindsLiability.LoanOther,
              secured: false,
            },
          },
        ],
      },
      {
        id: 'other-liability',
        label: 'Other Liability',
        value: {
          category: NodifiEnumKindsLiability.Liability,
          kind: NodifiEnumKindsLiability.OtherLiability,
          parentKind: NodifiEnumKindsLiability.OtherLiability,
          secured: false,
        },
        children: [
          {
            id: 'hecs-helps',
            label: 'HECS-HELP',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.HECSHELP,
              parentKind: NodifiEnumKindsLiability.OtherLiability,
              secured: false,
            },
          },
          {
            id: 'outstanding-taxation',
            label: 'Outstanding Taxation',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.OutstandingTaxation,
              parentKind: NodifiEnumKindsLiability.OtherLiability,
              secured: false,
            },
          },
          {
            id: 'other-liability',
            label: 'Other Liability',
            value: {
              category: NodifiEnumKindsLiability.Liability,
              kind: NodifiEnumKindsLiability.OtherLiability,
              parentKind: NodifiEnumKindsLiability.OtherLiability,
              secured: false,
            },
          },
        ],
      },
    ],
  },
];
