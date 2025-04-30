import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetTheme = (enabled: boolean) => {
  return useQuery<App.AccountSettings.Theme.Data.Responses.ThemeData>({
    queryKey: ['account-settings', 'theme'],
    queryFn: () => clientApi.get('account-settings/theme'),
    enabled: !!enabled,
  });
};
