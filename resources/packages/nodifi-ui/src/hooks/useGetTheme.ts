import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useGetTheme = (enabled: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<App.AccountSettings.Theme.Data.Responses.ThemeData>({
    queryKey: ['account-settings', 'theme'],
    queryFn: () => client.get('account-settings/theme'),
    enabled: !!enabled,
  });
};
