import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetCurrentDirectIntegration = (application?: string, options?: { throwOnError: boolean }) => {
  return useQuery<App.Enablement.DirectIntegrations.Data.Responses.DirectIntegrationData>({
    queryKey: ['applications', application, 'enablement', 'direct-integrations', 'current'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/direct-integrations/current`),
    enabled: !!application,
    placeholderData: keepPreviousData,
    ...options,
  });
};
