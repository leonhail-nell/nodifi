import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { FinancialScorecardFormSchemaType } from '../../schemas';

const transformFinancialData = (data?: FinancialScorecardFormSchemaType) => {
  return {
    ...data,
    periods: data?.periods.map((period) => ({
      numberOfDays: period.numberOfDays,
      year: period?.year,
      dataType: period?.dataType,
      numberOfMonths: period?.numberOfMonths,
      operatingRevenue: period?.operatingRevenue,
      costOfGoodsSold: period?.costOfGoodsSold,
      taxPaid: period?.taxPaid,
      netProfitBeforeTax: period?.netProfitBeforeTax,
      interestPaid: period?.interestPaid,
      depreciationAmount: period?.depreciationAmount,
      amortisationAmount: period?.amortisationAmount,
      incomeExpenseAdjustments: period?.incomeExpenseAdjustments,
      totalIncomeExpenseAdjustments: period?.totalIncomeExpenseAdjustments,
      ownersSalaryAdjustments: period?.ownersSalaryAdjustments,
      dividends: period?.dividends,
      cashRatio: {
        ...period?.cashRatio,
        year: period.year,
      },
      balanceSheet: {
        numberOfMonths: period?.balanceSheet?.numberOfMonths,
        cash: period?.balanceSheet?.cash,
        accountsReceivable: period?.balanceSheet?.accountsReceivable,
        accountsPayable: period?.balanceSheet?.accountsPayable,
        totalLiabilities: period?.balanceSheet?.totalLiabilities,
        totalCurrentLiabilities: period?.balanceSheet?.totalCurrentLiabilities,
        inventory: period?.balanceSheet?.inventory,
        fixedAssets: period?.balanceSheet?.fixedAssets,
        totalAssets: period?.balanceSheet?.totalAssets,
        totalCurrentAssets: period?.balanceSheet?.totalCurrentAssets,
      },
      lending: {
        currentLoans: period?.lending?.currentLoans,
        nonCurrentLoans: period?.lending?.nonCurrentLoans,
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
    keepPreviousData: true,
  });
};
