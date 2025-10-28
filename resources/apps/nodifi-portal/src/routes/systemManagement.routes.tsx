import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router-dom';

export const systemManagementRoutes = (): RouteObject[] => [
  {
    path: paths.systemManagement.path,
    children: [
      {
        index: true,
        lazy: async () => await import('@/pages/SystemManagementTools.page').then(convertModule()),
      },
      {
        path: paths.systemManagement.integrations.path,
        lazy: async () => await import('@nodifi/pages/SystemManagement/IntegrationSettings.page').then(convertModule()),
      },
      {
        path: paths.systemManagement.groupSettings.path,
        lazy: async () => await import('@nodifi/pages/SystemManagement/GroupSettings.page').then(convertModule()),
      },
    ],
  },
];
