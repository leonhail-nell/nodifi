import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useDefaultGroupUsers = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.UserData[]>({
    queryKey: ['getDefaultGroupUsers'],
    queryFn: () => client.get('users/default-group'),
  });
};
