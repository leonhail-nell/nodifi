import { PeriodFormSchemaType } from '@/components/FinancialScorecard/FinancialScorecard.schema';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

const transformAnnualisedData = (data?: PeriodFormSchemaType) => {
  return {
    year: data?.year,
    dataType: data?.dataType,
    numberOfMonths: data?.numberOfMonths,
    operatingRevenue: data?.operatingRevenue,
    costOfGoodsSold: data?.costOfGoodsSold,
    netProfitBeforeTax: data?.netProfitBeforeTax,
    taxPaid: data?.taxPaid,
    interestPaid: data?.interestPaid,
    depreciationAmount: data?.depreciationAmount,
    totalIncomeExpenseAdjustments: data?.totalIncomeExpenseAdjustments,
    ownersSalaryAdjustments: data?.ownersSalaryAdjustments,
    dividends: data?.dividends,
  };
};

export const useAnnualiseFinancialScorecard = (data?: PeriodFormSchemaType, isOpen?: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.FinancialScorecards.Data.Period>({
    queryKey: ['getFinancialScorecard'],
    queryFn: () => client.post('calculators/financial-scorecard/annualise', { ...transformAnnualisedData(data) }),
    enabled: !!isOpen && !!data?.dataType && data?.operatingRevenue !== '0',
    keepPreviousData: true,
  });
};
