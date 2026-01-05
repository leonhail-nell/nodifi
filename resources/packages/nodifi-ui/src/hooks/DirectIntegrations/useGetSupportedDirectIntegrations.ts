import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetSupportedDirectIntegrations = (application?: string, enabled?: boolean) => {
  return useQuery<App.Enablement.DirectIntegrations.Data.Responses.SupportedDirectIntegrationsData>({
    queryKey: ['applications', application, 'enablement', 'direct-integrations', 'supported'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/direct-integrations/supported`),
    enabled: !!application && enabled,
    placeholderData: keepPreviousData,
  });
};
