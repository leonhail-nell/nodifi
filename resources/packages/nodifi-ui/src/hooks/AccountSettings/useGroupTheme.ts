import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useGroupTheme = (enabled = true) => {
  return useQuery<App.AccountSettings.Group.Http.Responses.GroupThemeData>({
    queryKey: queryKeys.accountSettings.group.theme,
    queryFn: () => clientApi.get('account-settings/group/theme'),
    enabled,
  });
};
