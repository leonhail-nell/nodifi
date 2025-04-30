import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useCurrentUser = (enabled = true) => {
  return useQuery<{ user: App.Data.UserData; tenant: App.Data.TenantData }>({
    queryKey: ['users', 'current-user'],
    queryFn: () => clientApi.get('users/current-user'),
    enabled: enabled,
  });
};
