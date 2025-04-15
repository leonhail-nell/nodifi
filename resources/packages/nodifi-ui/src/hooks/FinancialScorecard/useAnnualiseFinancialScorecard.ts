import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { PeriodFormSchemaType } from '../../schemas';
import { removeNonNumeric } from '../../utils';

const transformAnnualisedData = (data?: PeriodFormSchemaType) => {
  return {
    year: data?.year,
    dataType: data?.dataType,
    numberOfMonths: data?.numberOfMonths,
    operatingRevenue: removeNonNumeric(data?.operatingRevenue || '0'),
    costOfGoodsSold: removeNonNumeric(data?.costOfGoodsSold || '0'),
    netProfitBeforeTax: removeNonNumeric(data?.netProfitBeforeTax || '0'),
    taxPaid: removeNonNumeric(data?.taxPaid || '0'),
    interestPaid: removeNonNumeric(data?.interestPaid || '0'),
    depreciationAmount: removeNonNumeric(data?.depreciationAmount || '0'),
    amortisationAmount: removeNonNumeric(data?.amortisationAmount || '0'),
    incomeExpenseAdjustments: data?.incomeExpenseAdjustments ?? [],
    totalIncomeExpenseAdjustments: removeNonNumeric(data?.totalIncomeExpenseAdjustments || '0'),
    ownersSalaryAdjustments: removeNonNumeric(data?.ownersSalaryAdjustments || '0'),
    dividends: removeNonNumeric(data?.dividends || '0'),
  };
};

export const useAnnualiseFinancialScorecard = (data?: PeriodFormSchemaType, isOpen?: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.FinancialScorecards.Data.Period>({
    queryKey: ['calculators', 'financial-scorecard', 'annualise', data],
    queryFn: () =>
      client.post('calculators/financial-scorecard/annualise', {
        ...transformAnnualisedData(data?.annualised?.dataType === 'Annualised' ? data?.annualised : data),
      }),
    enabled: !!isOpen && !!data?.dataType && data?.operatingRevenue !== '0',
    keepPreviousData: true,
  });
};
