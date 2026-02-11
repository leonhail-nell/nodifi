import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

export const useGetAvailableOwners = ({
  application,
  filter,
  enabled,
}: {
  application?: string;
  filter?: string;
  enabled?: boolean;
}) => {
  return useQuery<Paginator<App.Data.UserListData>>({
    queryKey: ['applications', application, 'available-owners', filter],
    queryFn: () => clientApi.get(`applications/${application}/available-owners`, { filter, per_page: 20 }),
    enabled: !!application && enabled,
  });
};
