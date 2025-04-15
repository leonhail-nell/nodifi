import { PeriodFormSchemaType } from '../schemas';

export const transformPeriodResponseData = (
  period: App.Calculators.FinancialScorecards.Data.Period
): PeriodFormSchemaType => {
  return {
    ...period,
    grossMargin: period.grossMargin.value,
    netProfitAfterTax: period.netProfitAfterTax.value,
    ebitda: period.ebitda.value,
    operatingExpenses: period.operatingExpenses.value,
    operatingRevenue: period.operatingRevenue.value,
    costOfGoodsSold: period.costOfGoodsSold.value,
    taxPaid: period.taxPaid.value,
    netProfitBeforeTax: period.netProfitBeforeTax.value,
    interestPaid: period.interestPaid.value,
    depreciationAmount: period.depreciationAmount.value,
    amortisationAmount: period.amortisationAmount?.value ?? '',
    incomeExpenseAdjustments:
      period.incomeExpenseAdjustments?.map((adjustment) => ({
        ...adjustment,
        description: adjustment.description,
        amount: adjustment.amount?.value ?? '',
      })) ?? [],
    totalIncomeExpenseAdjustments: period.totalIncomeExpenseAdjustments?.value ?? '',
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
      ebitda: period.ebitda.value,
      operatingExpenses: period.operatingExpenses.value,
      operatingRevenue: period.operatingRevenue.value,
      costOfGoodsSold: period.costOfGoodsSold.value,
      taxPaid: period.taxPaid.value,
      netProfitBeforeTax: period.netProfitBeforeTax.value,
      interestPaid: period.interestPaid.value,
      depreciationAmount: period.depreciationAmount.value,
      totalIncomeExpenseAdjustments: period.totalIncomeExpenseAdjustments?.value ?? '',
      amortisationAmount: period.amortisationAmount?.value ?? '',
      incomeExpenseAdjustments:
        period.incomeExpenseAdjustments?.map((adjustment) => ({
          ...adjustment,
          description: adjustment.description,
          amount: adjustment.amount?.value ?? '',
        })) ?? [],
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
  };
};
