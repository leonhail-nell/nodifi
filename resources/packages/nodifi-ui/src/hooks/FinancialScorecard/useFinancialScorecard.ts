import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { FinancialScorecardFormSchemaType } from '../../schemas';

const transformFinancialData = (data?: FinancialScorecardFormSchemaType) => {
  return {
    ...data,
    periods: data?.periods.map((period) => ({
      numberOfDays: period.numberOfDays,
      year: period?.year,
      dataType: period?.dataType,
      numberOfMonths: period?.numberOfMonths,
      operatingRevenue: Number(period?.operatingRevenue) || 0,
      costOfGoodsSold: Number(period?.costOfGoodsSold) || 0,
      netProfitBeforeTax: Number(period?.netProfitBeforeTax) || 0,
      taxPaid: Number(period?.taxPaid) || 0,
      interestPaid: Number(period?.interestPaid) || 0,
      depreciationAmount: Number(period?.depreciationAmount) || 0,
      amortisationAmount: Number(period?.amortisationAmount) || 0,
      incomeExpenseAdjustments: period?.incomeExpenseAdjustments,
      totalIncomeExpenseAdjustments: period?.totalIncomeExpenseAdjustments,
      ownersSalaryAdjustments: Number(period?.ownersSalaryAdjustments) || 0,
      dividends: Number(period?.dividends) || 0,
      cashRatio: {
        ...period?.cashRatio,
        year: period.year,
      },
      balanceSheet: {
        numberOfMonths: period?.balanceSheet?.numberOfMonths,
        cash: Number(period?.balanceSheet?.cash) || 0,
        accountsReceivable: Number(period?.balanceSheet?.accountsReceivable) || 0,
        accountsPayable: Number(period?.balanceSheet?.accountsPayable) || 0,
        totalLiabilities: Number(period?.balanceSheet?.totalLiabilities) || 0,
        totalCurrentLiabilities: Number(period?.balanceSheet?.totalCurrentLiabilities) || 0,
        inventory: Number(period?.balanceSheet?.inventory) || 0,
        fixedAssets: Number(period?.balanceSheet?.fixedAssets) || 0,
        totalAssets: Number(period?.balanceSheet?.totalAssets) || 0,
        totalCurrentAssets: Number(period?.balanceSheet?.totalCurrentAssets) || 0,
      },
      lending: {
        currentLoans: Number(period?.lending?.currentLoans) || 0,
        nonCurrentLoans: Number(period?.lending?.nonCurrentLoans) || 0,
      },
    })),
  };
};

export const useFinancialScorecard = (data?: { input: FinancialScorecardFormSchemaType }) => {
  return useQuery({
    queryKey: ['calculators', 'financial-scorecard', data],
    queryFn: (): Promise<App.Calculators.FinancialScorecards.Data.Scorecard> =>
      clientApi.post('calculators/financial-scorecard', { ...transformFinancialData(data?.input) }),
    enabled:
      !!data?.input.periodType && !!data?.input.numberOfPeriods && !!data.input.toYear && data.input.periods.length > 0,
    placeholderData: keepPreviousData,
  });
};
