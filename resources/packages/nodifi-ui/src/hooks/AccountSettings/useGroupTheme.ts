import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { QueryKeys } from '../../utils';

export const useGroupTheme = () => {
  return useQuery<App.AccountSettings.Group.Http.Responses.GroupThemeData>({
    queryKey: QueryKeys.accountSettings.group.theme,
    queryFn: () => clientApi.get('account-settings/group/theme'),
  });
};
