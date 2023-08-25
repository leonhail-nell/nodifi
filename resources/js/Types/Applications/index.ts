import {
  type ApplicationPages,
  type AssetParent,
  type AssetsConfiguration,
  type BasicDetailsParts,
  type ExpenseCategory,
  type FullDetailsParts,
  type IncomeConfiguration,
  type IncomeDetails,
  type IncomeRows,
  type PeopleSubTabs,
  type PurchaseConfiguration,
  type PurchaseDetails,
  type PurchaseRows,
} from '@/Constants';

export interface ApplicationConfiguration {
  [key: string]: {
    rows: string[];
    details: ApplicationConfiguration | string[];
  };
}

export type IncomeRowsType = keyof typeof IncomeRows;
export type IncomeDetailsType = keyof typeof IncomeDetails;
export type IncomeConfigurationType = keyof typeof IncomeConfiguration;
export type AssetsConfigurationType = keyof typeof AssetsConfiguration;
export type KeyOfApplicationPages = keyof typeof ApplicationPages;
export type TypeOfApplicationPages = (typeof ApplicationPages)[KeyOfApplicationPages];
export type KeyOfPeopleSubTabs = keyof typeof PeopleSubTabs;
export type TypeOfPeopleSubTabs = (typeof PeopleSubTabs)[KeyOfPeopleSubTabs];
export type FullDetailsPartsType = keyof typeof FullDetailsParts;
export type BasicDetailsPartsType = keyof typeof BasicDetailsParts;
export type KeyOfAssetParent = keyof typeof AssetParent;
export type TypeOfAssetParent = (typeof AssetParent)[KeyOfAssetParent];
export type KeyOfExpenseCategory = keyof typeof ExpenseCategory;
export type TypeOfExpenseCategory = (typeof ExpenseCategory)[KeyOfExpenseCategory];
export type KeyOfPurchaseConfiguration = keyof typeof PurchaseConfiguration;
export type TypeOfPurchaseConfiguration = (typeof PurchaseConfiguration)[KeyOfPurchaseConfiguration];
export type KeyOfPurchaseDetails = keyof typeof PurchaseDetails;
export type TypeOfPurchaseDetails = (typeof PurchaseDetails)[KeyOfPurchaseDetails];
export type KeyOfPurchaseRows = keyof typeof PurchaseRows;
export type TypeOfPurchaseRows = (typeof PurchaseRows)[KeyOfPurchaseRows];
