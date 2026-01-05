import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetCalculator = (application?: string, calculator?: string, options?: { throwOnError: boolean }) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'calculators', calculator],
    queryFn: () => clientApi.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
    ...options,
  });
};
