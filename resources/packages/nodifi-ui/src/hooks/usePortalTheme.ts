import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const usePortalTheme = (enabled = true) => {
  return useQuery<App.AccountSettings.Group.Http.Responses.GroupThemeData>({
    queryKey: ['portal', 'theme'],
    queryFn: () => clientApi.get('portal/theme'),
    enabled,
  });
};
