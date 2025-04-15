import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetIntegrations = () => {
  const { client } = useHttpClientContext();

  return useQuery<Array<App.AccountSettings.Integrations.Data.Responses.IntegrationData>>({
    queryKey: ['account-settings', 'integrations'],
    queryFn: () => client.get(`account-settings/integrations`),
  });
};
