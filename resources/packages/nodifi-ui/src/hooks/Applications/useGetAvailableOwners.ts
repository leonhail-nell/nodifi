import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetAvailableOwners = ({ application, filter }: { application?: string; filter?: string }) => {
  return useQuery<App.Data.UserListData[]>({
    queryKey: ['users', 'accessible-users', filter],
    queryFn: () => clientApi.get(`applications/${application}/available-owners`, { filter }),
    enabled: !!application,
  });
};
