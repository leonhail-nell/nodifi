import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAccessibleGroups = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Groups.GroupListData[]>({
    queryKey: ['getAccessibleGroups'],
    queryFn: () => client.get('users/accessible-groups'),
  });
};
