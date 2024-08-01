import { useHttpClientContext } from '@/providers';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { useQuery } from '@tanstack/react-query';

export const useAmortisationCalculator = (data?: AmortisationCalculatorFormSchemaType) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useAmortisationCalculator', data],
    queryFn: () => client.post<App.Calculators.StructuredPayments.Data.Output>(`calculators/structured-payments`, data),
    enabled: !!data,
    keepPreviousData: true,
  });
};
