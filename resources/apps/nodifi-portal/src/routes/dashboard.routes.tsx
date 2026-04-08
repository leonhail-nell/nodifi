import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule } from '@nodifi/utils';
import { redirect, RouteObject } from 'react-router';

export const dashboardRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.dashboard.path, showTabs: true },
    path: paths.dashboard.path,
    children: [
      {
        index: true,
        loader: () => redirect(paths.dashboard.business.href()),
      },
      {
        lazy: async () => await import('@nodifi/pages/DetailsLayout.page').then(convertModule()),
        children: [
          {
            path: paths.dashboard.business.path,
            lazy: async () => await import('@nodifi/pages/Dashboard/BusinessDashboard.page').then(convertModule()),
          },
          {
            path: paths.dashboard.broker.path,
            lazy: async () => await import('@nodifi/pages/Dashboard/BrokerDashboard.page').then(convertModule()),
          },
          {
            path: paths.dashboard.introducer.path,
            lazy: async () => await import('@nodifi/pages/Dashboard/IntroducerDashboard.page').then(convertModule()),
          },
        ],
      },
      {
        path: `${paths.dashboard.business.path}/${paths.dashboard.business.pipelineSettlements.path}`,
        lazy: async () =>
          await import('@nodifi/pages/Dashboard/PipelineBusinessSettlements.page').then(convertModule()),
      },
      {
        path: `${paths.dashboard.business.path}/${paths.dashboard.business.pipelineNotSettled.path}`,
        lazy: async () => await import('@nodifi/pages/Dashboard/PipelineBusinessNotSettled.page').then(convertModule()),
      },
      {
        path: `${paths.dashboard.broker.path}/${paths.dashboard.broker.pipelineSettlements.path}`,
        lazy: async () => await import('@nodifi/pages/Dashboard/PipelineBrokerSettlements.page').then(convertModule()),
      },
      {
        path: `${paths.dashboard.broker.path}/${paths.dashboard.broker.pipelineNotSettled.path}`,
        lazy: async () => await import('@nodifi/pages/Dashboard/PipelineBrokerNotSettled.page').then(convertModule()),
      },
      {
        path: `${paths.dashboard.introducer.path}/${paths.dashboard.introducer.pipelineSettlements.path}`,
        lazy: async () =>
          await import('@nodifi/pages/Dashboard/PipelineIntroducerSettlements.page').then(convertModule()),
      },
      {
        path: `${paths.dashboard.introducer.path}/${paths.dashboard.introducer.pipelineNotSettled.path}`,
        lazy: async () =>
          await import('@nodifi/pages/Dashboard/PipelineIntroducerNotSettled.page').then(convertModule()),
      },
    ],
  },
];
