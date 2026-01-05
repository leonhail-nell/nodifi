import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useAccessibleUsers = ({
  filter,
  groupId,
  canOwnApplications = false,
  enabled = true,
}: {
  filter?: string;
  groupId?: string;
  canOwnApplications?: boolean;
  enabled?: boolean;
}) => {
  return useQuery<App.Data.UserListData[]>({
    queryKey: ['users', 'accessible-users', filter, groupId, canOwnApplications],
    queryFn: () =>
      clientApi.get('users/accessible-users', {
        filter,
        groupId,
        canOwnApplications: canOwnApplications ? 1 : 0,
      }),
    enabled: enabled,
    placeholderData: keepPreviousData,
  });
};
