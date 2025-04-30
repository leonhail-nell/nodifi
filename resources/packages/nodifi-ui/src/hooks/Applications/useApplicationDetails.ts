import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useApplicationDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.Enablement.Data.Responses.ApplicationData>({
    queryKey: ['applications', application, 'enablement', 'application-details'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/application-details`),
    enabled: !!application,
    ...options,
  });
};
