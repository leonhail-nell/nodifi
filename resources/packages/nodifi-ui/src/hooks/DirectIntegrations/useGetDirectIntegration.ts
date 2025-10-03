import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetDirectIntegration = (application?: string, enabled?: boolean) => {
  return useQuery<App.Enablement.DirectIntegrations.Data.Responses.DirectIntegrationData>({
    queryKey: ['applications', application, 'enablement', 'direct-integrations', 'current'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/direct-integrations/current`),
    enabled: !!application && enabled,
    keepPreviousData: true,
    useErrorBoundary: true,
  });
};
