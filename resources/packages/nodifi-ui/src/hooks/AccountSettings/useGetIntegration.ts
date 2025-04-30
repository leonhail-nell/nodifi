import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIntegration = (connectorType?: string) => {
  return useQuery<App.AccountSettings.Integrations.Data.Responses.IntegrationData>({
    queryKey: ['account-settings', 'integrations', connectorType],
    queryFn: () => clientApi.get(`account-settings/integrations/${connectorType}`),
    enabled: !!connectorType,
  });
};
