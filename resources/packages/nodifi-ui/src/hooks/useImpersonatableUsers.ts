import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export interface ImpersonatableUser {
  id: string;
  name: string;
  email: string;
}

export interface ImpersonatableGroup {
  groupId: string | null;
  groupName: string;
  users: ImpersonatableUser[];
}

export const useImpersonatableUsers = ({ filter, enabled = true }: { filter?: string; enabled?: boolean }) => {
  return useQuery<ImpersonatableGroup[]>({
    queryKey: ['users', 'impersonation', 'users', filter],
    queryFn: () => clientApi.get('users/impersonation/users', { filter }),
    enabled,
    placeholderData: keepPreviousData,
  });
};
