import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useCurrentUser = (enabled = true) => {
  const { client } = useHttpClientContext();

  return useQuery<{ user: App.Data.UserData; tenant: App.Data.TenantData }>({
    queryKey: ['users', 'current-user'],
    queryFn: () => client.get('users/current-user'),
    enabled: enabled,
  });
};
