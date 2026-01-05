import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetDirectIntegrationsValidation = (application?: string, options?: { throwOnError: boolean }) => {
  return useQuery<App.Enablement.DirectIntegrations.Data.Responses.ValidationData>({
    queryKey: ['applications', application, 'enablement', 'direct-integrations', 'validation'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/direct-integrations/validation`),
    enabled: !!application,
    placeholderData: keepPreviousData,
    ...options,
  });
};
