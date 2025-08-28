import { clientApi } from '@nodifi/client-api';
import { QueryKeys } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect, RouteObject } from 'react-router-dom';
import { crmLoader } from './loaders/crmLoader';
import { paths } from './paths';

export const newReferralRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    id: paths.newReferral.path,
    path: paths.newReferral.path,
    loader: async () => await crmLoader({ queryClient }),
    children: [
      {
        index: true,
        loader: async () => {
          const userData = await queryClient.fetchQuery<{
            user: App.Data.UserData;
            tenant: App.Data.TenantData;
          }>({
            queryKey: QueryKeys.users.current,
            queryFn: () => clientApi.get('users/current-user'),
          });

          if (userData && userData.user?.defaultGroup?.isHubOwner) {
            return redirect(paths.newReferral.create.href());
          } else {
            return redirect(paths.newReferral.wizard.href());
          }
        },
      },
      {
        path: paths.newReferral.create.path,
        lazy: async () => await import('@/pages/NewReferral.page').then(convertModule()),
      },
      {
        path: paths.newReferral.wizard.path,
        lazy: async () => await import('@/pages/NewReferralWizard.page').then(convertModule()),
      },
    ],
  },
];
