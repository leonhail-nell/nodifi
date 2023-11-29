import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useCurrentUser = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.UserData>({
    queryKey: ['getCurrentUser'],
    queryFn: () => client.get('users/current-user'),
  });
};
