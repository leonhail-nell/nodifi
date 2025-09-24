import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetDirectIntegrationsValidation = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.Enablement.DirectIntegrations.Data.Responses.ValidationData>({
    queryKey: ['applications', application, 'enablement', 'direct-integrations', 'validation'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/direct-integrations/validation`),
    enabled: !!application,
    keepPreviousData: true,
    ...options,
  });
};
