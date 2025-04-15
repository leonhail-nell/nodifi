import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

export const useAmortisationCalculator = (data?: AmortisationCalculatorFormSchemaType) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useAmortisationCalculator', data],
    queryFn: () => client.post<App.Calculators.StructuredPayments.Data.Output>(`calculators/structured-payments`, data),
    enabled: !!data,
    keepPreviousData: true,
  });
};
