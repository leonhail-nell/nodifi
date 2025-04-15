import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useApplicationDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.ApplicationData>({
    queryKey: ['applications', application, 'enablement', 'application-details'],
    queryFn: () => client.get(`applications/${application}/enablement/application-details`),
    enabled: !!application,
    ...options,
  });
};
