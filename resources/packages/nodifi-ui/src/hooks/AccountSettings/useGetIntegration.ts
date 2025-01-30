import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetIntegration = (connectorType?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.AccountSettings.Integrations.Data.Responses.IntegrationData>({
    queryKey: ['account-settings', 'integrations', connectorType],
    queryFn: () => client.get(`account-settings/integrations/${connectorType}`),
    enabled: !!connectorType,
  });
};
