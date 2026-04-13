import { clientApi } from '@nodifi/client-api';
import { dashboard as paths } from '@nodifi/paths/shared/dashboard.paths';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router';

export const dashboardLoader = async ({ queryClient }: { queryClient: QueryClient }) => {
  const userData = await queryClient.fetchQuery<{
    user: App.Data.UserData;
    tenant: App.Data.TenantData;
  }>({
    queryKey: queryKeys.users.current,
    queryFn: () => clientApi.get('users/current-user'),
  });

  return userData.user.features.canAccessBusinessDashboard
    ? redirect(paths.dashboard.business.href())
    : redirect(paths.dashboard.broker.href());
};
