import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIntegrations = () => {
  return useQuery<Array<App.AccountSettings.Integrations.Data.Responses.IntegrationData>>({
    queryKey: ['account-settings', 'integrations'],
    queryFn: () => clientApi.get(`account-settings/integrations`),
  });
};
