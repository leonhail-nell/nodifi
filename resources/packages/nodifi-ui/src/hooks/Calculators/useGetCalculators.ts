import { useHttpClientContext } from '@/providers';
import { BaseCalculatorInput } from '@/types';
import { useQuery } from '@tanstack/react-query';

export const useGetCalculators = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<{ data: (App.Calculators.Data.CalculatorData & { input: BaseCalculatorInput })[] }>({
    queryKey: ['applications', application, 'forms', 'calculators'],
    queryFn: () => client.get(`applications/${application}/forms/calculators`),
    enabled: !!application,
  });
};
