import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetConnectors = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.AccountSettings.Integrations.Data.UserConnectorsData>({
    queryKey: ['getConnectors'],
    queryFn: () => client.get(`account-settings/integrations`),
  });
};
