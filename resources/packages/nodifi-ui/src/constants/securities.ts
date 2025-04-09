import {
  NodifiEnumBodyType,
  NodifiEnumFuelType,
  NodifiEnumTransmission,
  NodifiEnumValuesCondition,
} from '@/types/enums';

export const conditionOptions = [
  {
    label: 'New',
    value: NodifiEnumValuesCondition.New,
  },
  {
    label: 'Used',
    value: NodifiEnumValuesCondition.Used,
  },
] as const;

export const bodyTypeOptions = [
  {
    value: NodifiEnumBodyType.Coupe,
    label: NodifiEnumBodyType.Coupe,
  },
  {
    value: NodifiEnumBodyType.Hatch,
    label: NodifiEnumBodyType.Hatch,
  },
  {
    value: NodifiEnumBodyType.Sedan,
    label: NodifiEnumBodyType.Sedan,
  },
  {
    value: NodifiEnumBodyType.FourWD,
    label: NodifiEnumBodyType.FourWD,
  },
  {
    value: NodifiEnumBodyType.Utility,
    label: NodifiEnumBodyType.Utility,
  },
  {
    value: NodifiEnumBodyType.StationWagon,
    label: NodifiEnumBodyType.StationWagon,
  },
];

export const transmissionOptions = [
  {
    value: NodifiEnumTransmission.Automatic,
    label: NodifiEnumTransmission.Automatic,
  },
  {
    value: NodifiEnumTransmission.Manual,
    label: NodifiEnumTransmission.Manual,
  },
  {
    value: NodifiEnumTransmission.CVT,
    label: NodifiEnumTransmission.CVT,
  },
];

export const fuelTypeOptions = [
  {
    value: NodifiEnumFuelType.Diesel,
    label: NodifiEnumFuelType.Diesel,
  },
  {
    value: NodifiEnumFuelType.Hybrid,
    label: NodifiEnumFuelType.Hybrid,
  },
  {
    value: NodifiEnumFuelType.Petrol,
    label: NodifiEnumFuelType.Petrol,
  },
  {
    value: NodifiEnumFuelType.Electric,
    label: NodifiEnumFuelType.Electric,
  },
  {
    value: NodifiEnumFuelType.PlugInHybridElectric,
    label: NodifiEnumFuelType.PlugInHybridElectric,
  },
];

export const PolicyFormDefaults = {
  type: '',
  description: '',
  provider: '',
  isFinanced: undefined,
  premium: '',
};
