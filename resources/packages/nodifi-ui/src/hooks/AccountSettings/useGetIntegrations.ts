import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetIntegrations = () => {
  const { client } = useHttpClientContext();

  return useQuery<Array<App.AccountSettings.Integrations.Data.Responses.IntegrationData>>({
    queryKey: ['account-settings', 'integrations'],
    queryFn: () => client.get(`account-settings/integrations`),
  });
};
