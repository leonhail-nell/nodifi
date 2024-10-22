import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualBusinessDetails = (
  application?: string,
  business?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.IndividualBusinessData>({
    queryKey: ['applications', application, 'enablement', 'business-entities', 'business', business],
    queryFn: () => client.get(`applications/${application}/enablement/business-entities/business/${business}`),
    enabled: !!application && !!business,
    ...options,
  });
};
