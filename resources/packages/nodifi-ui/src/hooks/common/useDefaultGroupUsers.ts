import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useDefaultGroupUsers = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.UserData[]>({
    queryKey: ['users', 'default-group'],
    queryFn: () => client.get('users/default-group'),
  });
};
