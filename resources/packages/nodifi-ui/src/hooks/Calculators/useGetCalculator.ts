import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetCalculator = (
  application?: string,
  calculator?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'calculators', calculator],
    queryFn: () => client.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
    ...options,
  });
};
