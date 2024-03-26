import { NodifiEnumValuesState } from '@/types/enums';

export const LoadingStatus = {
  Idle: 'idle',
  Loading: 'loading',
  Success: 'success',
  Error: 'error',
} as const;

export const DEFAULT_INDEX = 0;

export const DateFormat = {
  DAY_MONTH_YEAR: 'dd/MM/yyyy',
  DAY_MONTH_YEAR_TIME: "dd/MM/yyyy 'at' hh:mm aaa",
  MONTH_YEAR: 'MM/yyyy',
};

export const SortOrder = {
  asc: 'asc',
  desc: 'desc',
} as const;
export type KeyOfSortOrder = keyof typeof SortOrder;
export type TypeOfSortOrder = (typeof SortOrder)[KeyOfSortOrder];

export const stateOptions = [
  {
    value: NodifiEnumValuesState.AustralianCapitalTerritory,
    label: NodifiEnumValuesState.AustralianCapitalTerritory,
  },
  {
    value: NodifiEnumValuesState.NewSouthWales,
    label: NodifiEnumValuesState.NewSouthWales,
  },
  {
    value: NodifiEnumValuesState.NorthernTerritory,
    label: NodifiEnumValuesState.NorthernTerritory,
  },
  {
    value: NodifiEnumValuesState.Queensland,
    label: NodifiEnumValuesState.Queensland,
  },
  {
    value: NodifiEnumValuesState.SouthAustralia,
    label: NodifiEnumValuesState.SouthAustralia,
  },
  {
    value: NodifiEnumValuesState.Tasmania,
    label: NodifiEnumValuesState.Tasmania,
  },
  {
    value: NodifiEnumValuesState.Victoria,
    label: NodifiEnumValuesState.Victoria,
  },
  {
    value: NodifiEnumValuesState.WesternAustralia,
    label: NodifiEnumValuesState.WesternAustralia,
  },
];

export const NodifiIntegrations = {
  salesforce: 'salesforce',
  mycrm: 'mycrm',
  nodifi: 'nodifi',
} as const;
