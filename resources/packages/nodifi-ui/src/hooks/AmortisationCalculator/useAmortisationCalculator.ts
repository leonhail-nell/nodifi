import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

export const useAmortisationCalculator = (data?: AmortisationCalculatorFormSchemaType) => {
  return useQuery({
    queryKey: ['useAmortisationCalculator', data],
    queryFn: () =>
      clientApi.post<App.Calculators.StructuredPayments.Data.Output>(`calculators/structured-payments`, data),
    enabled: !!data,
    placeholderData: keepPreviousData,
  });
};
