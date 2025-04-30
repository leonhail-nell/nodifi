import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { BaseCalculatorInput } from '../../types';

export const useGetCalculators = (application?: string) => {
  return useQuery<{ data: (App.Calculators.Data.CalculatorData & { input: BaseCalculatorInput })[] }>({
    queryKey: ['applications', application, 'forms', 'calculators'],
    queryFn: () => clientApi.get(`applications/${application}/forms/calculators`),
    enabled: !!application,
  });
};
