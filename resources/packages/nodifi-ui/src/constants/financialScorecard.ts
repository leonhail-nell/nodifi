import { CalculatorsFinancialScorecardsEnumsDataType } from '@nodifi/types';
import { format } from 'date-fns';
import { FinancialScorecardFormSchemaType } from '../schemas';

export const DEFAULT_COLUMN_WIDTH = 256 as const;
export const DEFAULT_START_YEAR = 2000 as const;

export const NumberOfPeriodsOptions = ['1', '2', '3', '4'] as const;

export const defaultFinancialScorecardItem: FinancialScorecardFormSchemaType['periods'][0] = {
  grossProfit: '',
  grossMargin: 0,
  netProfitAfterTax: '',
  ebitda: '',
  numberOfDays: 0,
  operatingExpenses: '',
  year: format(Date.now(), 'yyyy'),
  dataType: CalculatorsFinancialScorecardsEnumsDataType.Draft,
  numberOfMonths: '12',
  operatingRevenue: '',
  costOfGoodsSold: '',
  taxPaid: '',
  interestPaid: '',
  depreciationAmount: '',
  amortisationAmount: '',
  totalIncomeExpenseAdjustments: '',
  incomeExpenseAdjustments: [],
  ownersSalaryAdjustments: '',
  dividends: '',
  netProfitBeforeTax: '',
  cashRatio: {
    workingCapitalDays: 0,
    receivableDays: 0,
    inventoryDays: 0,
    payablesDays: 0,
  },
  balanceSheet: {
    numberOfMonths: '12',
    cash: '',
    accountsReceivable: '',
    inventory: '',
    fixedAssets: '',
    totalAssets: '',
    totalCurrentAssets: '',
    accountsPayable: '',
    totalLiabilities: '',
    totalCurrentLiabilities: '',
  },
  lending: {
    totalExistingLending: '',
    currentLoans: '',
    nonCurrentLoans: '',
  },
  annualisationCommentary: {
    variations: {
      price: '',
      cogs: '',
      overheads: '',
      sales: '',
    },
    balanceSheet: {
      creditorTermsOfTrade: {
        days: '',
        comments: '',
      },
      debitorTermsOfTrade: {
        days: '',
        comments: '',
      },
      inventoryTurnover: {
        days: '',
        comments: '',
      },
    },
  },
  annualised: {
    year: '',
    dataType: CalculatorsFinancialScorecardsEnumsDataType.Interim,
    grossProfit: '',
    grossMargin: 0,
    netProfitAfterTax: '',
    ebitda: '',
    numberOfDays: 0,
    operatingExpenses: '',
    numberOfMonths: '12',
    operatingRevenue: '',
    costOfGoodsSold: '',
    taxPaid: '',
    interestPaid: '',
    depreciationAmount: '',
    amortisationAmount: '',
    totalIncomeExpenseAdjustments: '',
    incomeExpenseAdjustments: [],
    ownersSalaryAdjustments: '',
    dividends: '',
    netProfitBeforeTax: '',
    cashRatio: {
      workingCapitalDays: 0,
      receivableDays: 0,
      inventoryDays: 0,
      payablesDays: 0,
    },
    balanceSheet: {
      numberOfMonths: '12',
      cash: '',
      accountsReceivable: '',
      inventory: '',
      fixedAssets: '',
      totalAssets: '',
      totalCurrentAssets: '',
      accountsPayable: '',
      totalLiabilities: '',
      totalCurrentLiabilities: '',
    },
    lending: {
      totalExistingLending: '',
      currentLoans: '',
      nonCurrentLoans: '',
    },
  },
};
