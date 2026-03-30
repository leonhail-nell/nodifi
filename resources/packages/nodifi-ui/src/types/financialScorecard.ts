import {
  TypeOfCalculatorsFinancialScorecardsEnumsDataType,
  TypeOfCalculatorsFinancialScorecardsEnumsPeriodType,
} from '@nodifi/types';

// TODO: update type when we have BE outputs
export interface BalanceSheetData {
  numberOfMonths: string;
  cash: string;
  accountsReceivable: string;
  inventory: string;
  fixedAssets: string;
  totalAssets: string;
  totalCurrentAssets: string;
  accountsPayable: string;
  totalCurrentLiabilities: string;
  totalLiabilities: string;
  loansCurrent: string;
  loansNonCurrent: string;
}

export interface CommentsData {
  price: string;
  cogs: string;
  overheads: string;
  sales: string;
  termsOfTradeCreditors: string;
  termsOfTradeCreditorsDays: string;
  termsOfTradeDebitors: string;
  termsOfTradeDebitorsDays: string;
  inventoryTurnover: string;
  inventoryTurnoverDays: string;
}

export interface PeriodData {
  year: string;
  dataType: TypeOfCalculatorsFinancialScorecardsEnumsDataType;
  numberOfMonths: string;
  operatingRevenue: string;
  costOfGoodsSold: string;
  taxPaid: string;
  interestPaid: string;
  depreciationAmount: string;
  totalIncomeExpenseAdjustments: string;
  totalExistingLending: App.Data.MoneyData;
  ownersSalaryAdjustments: string;
  dividends: string;
  grossProfit: App.Data.MoneyData;
  grossMargin: number;
  netProfitBeforeTax: App.Data.MoneyData;
  netProfitAfterTax: App.Data.MoneyData;
  balanceSheet: BalanceSheetData;
  comments: CommentsData;
  ebitda: App.Data.MoneyData;
}

export interface ScorecardData {
  description: string;
  periodType: TypeOfCalculatorsFinancialScorecardsEnumsPeriodType;
  numberOfPeriods: string;
  toYead: string;
  periods: PeriodData[];
}
