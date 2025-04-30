import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useDefaultGroupUsers = () => {
  return useQuery<App.Data.UserData[]>({
    queryKey: ['users', 'default-group'],
    queryFn: () => clientApi.get('users/default-group'),
  });
};
