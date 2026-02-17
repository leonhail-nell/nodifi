import { clientApi } from '@nodifi/client-api';
import { crmLoader } from '@nodifi/loaders';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule, queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect, RouteObject } from 'react-router';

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
            queryKey: queryKeys.users.current,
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
        lazy: async () => await import('@nodifi/pages/NewReferral.page').then(convertModule()),
      },
      {
        path: paths.newReferral.wizard.path,
        lazy: async () => await import('@nodifi/pages/NewReferralWizard.page').then(convertModule()),
      },
      {
        path: paths.newReferral.privateIntroducer.path,
        lazy: async () =>
          await import('@nodifi/pages/NewReferral/CreatePrivateIntroducerReferral.page').then(convertModule()),
      },
    ],
  },
];
