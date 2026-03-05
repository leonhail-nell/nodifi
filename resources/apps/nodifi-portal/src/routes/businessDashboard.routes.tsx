import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router';

export const businessDashboardRoutes = (): RouteObject[] => [
  {
    path: paths.businessDashboard.path,
    lazy: async () => await import('@nodifi/pages/BusinessDashboard/BusinessDashboard.page').then(convertModule()),
  },
  {
    path: paths.businessDashboard.pipelineSettlements.href(),
    lazy: async () => await import('@nodifi/pages/BusinessDashboard/PipelineSettlementsPage').then(convertModule()),
  },
];
