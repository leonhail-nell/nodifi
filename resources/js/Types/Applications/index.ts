import type {
  ApplicationTabs,
  BasicDetailsParts,
  FullDetailsParts,
  IncomeConfiguration,
  IncomeDetails,
  IncomeRows,
  PeopleSubTabs,
} from '@/Constants';

export type IncomeRowsType = keyof typeof IncomeRows;
export type IncomeDetailsType = keyof typeof IncomeDetails;
export type IncomeConfigurationType = keyof typeof IncomeConfiguration;
export type ApplicationTabsType = keyof typeof ApplicationTabs;
export type PeopleSubTabsType = keyof typeof PeopleSubTabs;
export type FullDetailsPartsType = keyof typeof FullDetailsParts;
export type BasicDetailsPartsType = keyof typeof BasicDetailsParts;
