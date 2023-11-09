import {
  type ApplicationActions,
  type ApplicationPages,
  type AssetParent,
  type AssetsConfiguration,
  type BasicDetailsParts,
  type DocumentsSubTabs,
  type ExpenseCategories,
  type ExpenseCategory,
  type ExpenseItems,
  type FeesAndInsuranceRows,
  type FullDetailsParts,
  type IncomeConfiguration,
  type IncomeDetails,
  type IncomeRows,
  type LoanDetailsConfiguration,
  type LoanRows,
  type PeopleSubTabs,
  type PurchaseConfiguration,
  type PurchaseDetails,
  type PurchaseRows,
  type RequirementRows,
  type RolesSubTabs,
} from '@/Constants';

export interface ApplicationConfiguration {
  [key: string]: {
    rows: string[];
    details: ApplicationConfiguration | string[];
  };
}

export type KeyOfIncomeRows = keyof typeof IncomeRows;
export type TypeOfIncomeRows = (typeof IncomeRows)[KeyOfIncomeRows];

export type KeyOfIncomeDetails = keyof typeof IncomeDetails;
export type TypeOfIncomeDetails = (typeof IncomeDetails)[KeyOfIncomeDetails];

export type KeyOfIncomeConfiguration = keyof typeof IncomeConfiguration;
export type TypeOfIncomeConfiguration = (typeof IncomeConfiguration)[KeyOfIncomeConfiguration];

export type KeyOfAssetsConfiguration = keyof typeof AssetsConfiguration;
export type TypeOfAssetsConfiguration = (typeof AssetsConfiguration)[KeyOfAssetsConfiguration];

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

export type KeyOfLoanDetailsConfiguration = keyof typeof LoanDetailsConfiguration;
export type TypeOfLoanDetailsConfiguration = (typeof LoanDetailsConfiguration)[KeyOfLoanDetailsConfiguration];

export type KeyOfLoanRows = keyof typeof LoanRows;
export type TypeOfLoanRows = (typeof LoanRows)[KeyOfLoanRows];

export type KeyOfExpenseItems = keyof typeof ExpenseItems;
export type TypeOfExpenseItems = (typeof ExpenseItems)[KeyOfExpenseItems];

export type KeyOfExpensesCategories = keyof typeof ExpenseCategories;
export type TypeOfExpenseCategories = (typeof ExpenseCategories)[KeyOfExpensesCategories];

export type KeyOfRequirementRows = keyof typeof RequirementRows;
export type TypeofRequurementRows = (typeof RequirementRows)[KeyOfRequirementRows];

export type KeyOfFeesAndInsuranceRows = keyof typeof FeesAndInsuranceRows;
export type TypeOfFeesAndInsuranceRows = (typeof FeesAndInsuranceRows)[KeyOfFeesAndInsuranceRows];

export type KeyOfDocumentsSubTabs = keyof typeof DocumentsSubTabs;
export type TypeOfDocumentsSubTabs = (typeof DocumentsSubTabs)[KeyOfDocumentsSubTabs];
export type ValuesOfDocumentsSubTabs = (typeof DocumentsSubTabs)[keyof typeof DocumentsSubTabs];

export type KeyOfRolesSubTabs = keyof typeof RolesSubTabs;
export type TypeOfRolesSubTabs = (typeof RolesSubTabs)[KeyOfRolesSubTabs];
export type ValuesOfRolesSubTabs = (typeof RolesSubTabs)[keyof typeof RolesSubTabs];

export type KeyOfApplicationActions = keyof typeof ApplicationActions;
export type TypeOfApplicationActions = (typeof ApplicationActions)[KeyOfApplicationActions];
export type ValuesOfApplicationActions = (typeof ApplicationActions)[keyof typeof ApplicationActions];
