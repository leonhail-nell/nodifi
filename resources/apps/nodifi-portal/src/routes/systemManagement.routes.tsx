import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router-dom';
import { paths } from './paths';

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
        lazy: async () => await import('@/pages/SystemManagement/IntegrationSettings.page').then(convertModule()),
      },
      {
        path: paths.systemManagement.groupSettings.path,
        lazy: async () => await import('@/pages/SystemManagement/GroupSettings.page').then(convertModule()),
      },
    ],
  },
];
