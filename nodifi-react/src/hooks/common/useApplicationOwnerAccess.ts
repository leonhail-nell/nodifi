import { ApplicationOwnerAccess } from '@/components';
import { useAccessibleGroups, useAccessibleUsers, useCurrentUser } from '@/hooks';

export const useApplicationOwnerAccess = (): ApplicationOwnerAccess => {
  const { data: currentUser } = useCurrentUser();
  const { data: groups } = useAccessibleGroups();
  const { data: users } = useAccessibleUsers('', currentUser?.user?.defaultGroup?.id ?? '');

  return {
    isFetched: !!users && !!groups,
    users: users ?? [],
    groups: groups ?? [],
    showGroups: (groups?.length ?? 0) > 1,
    showUser: (users?.length ?? 0) > 1,
  };
};
