import { FinancialScorecardFormSchemaType } from '@/components/FinancialScorecard/FinancialScorecard.schema';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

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

export const transformFinancialDataResponse = (
  data: App.Calculators.FinancialScorecards.Data.Scorecard
): FinancialScorecardFormSchemaType['periods'] => {
  return data?.periods?.map((period) => ({
    ...period,
    grossMargin: period.grossMargin.value,
    netProfitAfterTax: period.netProfitAfterTax.value,
    ebitdao: period.ebitdao.value,
    operatingExpenses: period.operatingExpenses.value,
    operatingRevenue: period.operatingRevenue.value,
    costOfGoodsSold: period.costOfGoodsSold.value,
    taxPaid: period.taxPaid.value,
    netProfitBeforeTax: period.netProfitBeforeTax.value,
    interestPaid: period.interestPaid.value,
    depreciationAmount: period.depreciationAmount.value,
    totalIncomeExpenseAdjustments: period.totalIncomeExpenseAdjustments.value,
    ownersSalaryAdjustments: period.ownersSalaryAdjustments.value,
    dividends: period.dividends.value,
    cashRatio: period.cashRatio,
    balanceSheet: {
      numberOfMonths: period.balanceSheet?.numberOfMonths || '',
      cash: period.balanceSheet?.cash.value || '',
      accountsReceivable: period.balanceSheet?.accountsReceivable.value || '',
      accountsPayable: period.balanceSheet?.accountsPayable.value || '',
      totalLiabilities: period.balanceSheet?.totalLiabilities.value || '',
      totalCurrentLiabilities: period.balanceSheet?.totalCurrentLiabilities.value || '',
      inventory: period.balanceSheet?.inventory.value || '',
      fixedAssets: period.balanceSheet?.fixedAssets.value || '',
      totalAssets: period.balanceSheet?.totalAssets.value || '',
      totalCurrentAssets: period.balanceSheet?.totalCurrentAssets.value || '',
    },
    lending: {
      totalExistingLending: period.lending?.totalExistingLending.value || '',
      currentLoans: period.lending?.currentLoans.value || '',
      nonCurrentLoans: period.lending?.nonCurrentLoans.value || '',
    },
    annualisationCommentary: {
      variations: {
        price: period.annualisationCommentary?.variations?.price || '',
        cogs: period.annualisationCommentary?.variations?.cogs || '',
        overheads: period.annualisationCommentary?.variations?.overheads || '',
        sales: period.annualisationCommentary?.variations?.sales || '',
      },
      balanceSheet: {
        creditorTermsOfTrade: {
          days: period.annualisationCommentary?.balanceSheet?.creditorTermsOfTrade?.days || '',
          comments: period.annualisationCommentary?.balanceSheet?.creditorTermsOfTrade?.comments || '',
        },
        debitorTermsOfTrade: {
          days: period.annualisationCommentary?.balanceSheet?.debitorTermsOfTrade?.days || '',
          comments: period.annualisationCommentary?.balanceSheet?.debitorTermsOfTrade?.comments || '',
        },
        inventoryTurnover: {
          days: period.annualisationCommentary?.balanceSheet?.inventoryTurnover?.days || '',
          comments: period.annualisationCommentary?.balanceSheet?.inventoryTurnover?.comments || '',
        },
      },
    },
    annualised: {
      ...period,
      year: period.year,
      dataType: period.dataType,
      grossMargin: period.grossMargin.value,
      netProfitAfterTax: period.netProfitAfterTax.value,
      ebitdao: period.ebitdao.value,
      operatingExpenses: period.operatingExpenses.value,
      operatingRevenue: period.operatingRevenue.value,
      costOfGoodsSold: period.costOfGoodsSold.value,
      taxPaid: period.taxPaid.value,
      netProfitBeforeTax: period.netProfitBeforeTax.value,
      interestPaid: period.interestPaid.value,
      depreciationAmount: period.depreciationAmount.value,
      totalIncomeExpenseAdjustments: period.totalIncomeExpenseAdjustments.value,
      ownersSalaryAdjustments: period.ownersSalaryAdjustments.value,
      dividends: period.dividends.value,
      balanceSheet: {
        numberOfMonths: period.balanceSheet?.numberOfMonths || '',
        cash: period.balanceSheet?.cash.value || '',
        accountsReceivable: period.balanceSheet?.accountsReceivable.value || '',
        accountsPayable: period.balanceSheet?.accountsPayable.value || '',
        totalLiabilities: period.balanceSheet?.totalLiabilities.value || '',
        totalCurrentLiabilities: period.balanceSheet?.totalCurrentLiabilities.value || '',
        inventory: period.balanceSheet?.inventory.value || '',
        fixedAssets: period.balanceSheet?.fixedAssets.value || '',
        totalAssets: period.balanceSheet?.totalAssets.value || '',
        totalCurrentAssets: period.balanceSheet?.totalCurrentAssets.value || '',
      },
      lending: {
        totalExistingLending: period.lending?.totalExistingLending.value || '',
        currentLoans: period.lending?.currentLoans.value || '',
        nonCurrentLoans: period.lending?.nonCurrentLoans.value || '',
      },
    },
  }));
};

export const useFinancialScorecard = (data?: { input: FinancialScorecardFormSchemaType }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['getFinancialScorecard', data?.input.periods],
    queryFn: (): Promise<App.Calculators.FinancialScorecards.Data.Scorecard> =>
      client.post('calculators/financial-scorecard', { ...transformFinancialData(data?.input) }),
    enabled: !!data?.input.periodType && !!data?.input.numberOfPeriods && !!data.input.toYear,
    keepPreviousData: true,
  });
};
