import { useQuery } from '@tanstack/react-query';
import { format } from 'date-fns';
import { useHttpClientContext } from '../providers';
import { YTDPayCalculatorFormSchemaType } from '../schemas';
import { transformCurrencyToStringNumeric } from '../utils';

export const useYTDPayCalculator = (formData?: YTDPayCalculatorFormSchemaType) => {
  const { client } = useHttpClientContext();

  const requestData = {
    frequency: formData?.payFrequency,
    type: formData?.type,
    financial_year_start: formData?.financialYearStart,
    paid_to_date: formData?.paidToDate ? format(formData.paidToDate, 'yyyy-MM-dd') : null,
    income: transformCurrencyToStringNumeric(formData?.income || '0'),
    mid_year_start_date: formData?.midYearStartDate ? format(formData.midYearStartDate, 'yyyy-MM-dd') : null,
  };

  return useQuery<{ data: App.Calculators.YearToDateWages.Data.YTDWageCalculatorOutput }>({
    queryKey: ['calculators', 'ytd-wage', requestData],
    queryFn: () => {
      return client.post('calculators/ytd-wage', requestData);
    },
    enabled: !!formData,
  });
};
