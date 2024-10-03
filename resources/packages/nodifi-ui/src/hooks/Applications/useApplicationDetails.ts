import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useApplicationDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.ApplicationData>({
    queryKey: ['useApplicationDetails', application],
    queryFn: () => client.get(`applications/${application}/enablement/application-details`),
    enabled: !!application,
    ...options,
  });
};
