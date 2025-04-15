import { ApplicationOwnerAccess } from '../components';
import { useAccessibleGroups } from './useAccessibleGroups';
import { useAccessibleUsers } from './useAccessibleUsers';
import { useFeatureAccess } from './useFeatureAccess';

export const useApplicationOwnerAccess = (): ApplicationOwnerAccess => {
  const { isAccessible, currentUser } = useFeatureAccess();
  const { data: groups } = useAccessibleGroups();
  const { data: users } = useAccessibleUsers({ groupId: currentUser?.user?.defaultGroup?.id ?? '' });

  const defaultUserId = currentUser?.user?.id ?? users?.at(0)?.id ?? '';
  const defaultUserGroupId = currentUser?.user?.defaultGroup?.id ?? groups?.at(0)?.id ?? '';

  return {
    isFetched: !!users && !!groups && !!isAccessible,
    users: users ?? [],
    groups: groups ?? [],
    showGroups: (groups?.length ?? 0) > 1,
    showUser: (users?.length ?? 0) > 1 && isAccessible('canSelectAppOwnerOthers'),
    canSelectSelf: isAccessible('canSelectAppOwnerOwn'),
    defaultUserId,
    defaultUserGroupId,
  };
};
