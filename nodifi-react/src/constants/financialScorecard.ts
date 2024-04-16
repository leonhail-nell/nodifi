import { FinancialScorecardFormSchemaType } from '@/components/FinancialScorecard/FinancialScorecard.schema';
import { CalculatorsFinancialScorecardEnumsDataType } from '@/types/enums';
import { format } from 'date-fns';

export const DEFAULT_COLUMN_WIDTH = 256 as const;
export const DEFAULT_START_YEAR = 2000 as const;

export const NumberOfPeriodsOptions = ['1', '2', '3', '4'] as const;

export const defaultFinancialScorecardItem: FinancialScorecardFormSchemaType['periods'][0] = {
  year: format(Date.now(), 'yyyy'),
  dataType: CalculatorsFinancialScorecardEnumsDataType.Draft,
  numberOfMonths: '12',
  operatingRevenue: '',
  costOfGoodsSold: '',
  taxPaid: '',
  interestPaid: '',
  depreciationAmount: '',
  totalIncomeExpenseAdjustments: '',
  ownersSalaryAdjustments: '',
  dividends: '',
  netProfitBeforeTax: '',
  balanceSheet: {
    numberOfMonths: '',
    cash: '',
    accountsReceivable: '',
    inventory: '',
    fixedAssets: '',
    totalAssets: '',
    totalCurrentAssets: '',
    accountsPayable: '',
    totalCurrentLiabilities: '',
    totalLiabilities: '',
    loansCurrent: '',
    loansNonCurrent: '',
  },
  comments: {
    price: '',
    cogs: '',
    overheads: '',
    sales: '',
    termsOfTradeCreditors: '',
    termsOfTradeCreditorsDays: '',
    termsOfTradeDebitors: '',
    termsOfTradeDebitorsDays: '',
    inventoryTurnover: '',
    inventoryTurnoverDays: '',
  },
};
