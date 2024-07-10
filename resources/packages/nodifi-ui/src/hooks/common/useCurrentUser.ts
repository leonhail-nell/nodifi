import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useCurrentUser = (enable?: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<{ user: App.Data.UserData; tenant: App.Data.TenantData }>({
    queryKey: ['getCurrentUser'],
    queryFn: () => client.get('users/current-user'),
    enabled: !!enable,
  });
};
