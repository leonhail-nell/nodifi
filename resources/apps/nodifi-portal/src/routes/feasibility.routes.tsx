import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ErrorBoundary } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router-dom';

export const feasibilityRoutes = (): RouteObject[] => [
  {
    path: paths.applications.application.commercial.feasibility.path,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Commercial/Feasibility/FeasibilityIndex.page').then(
            convertModule()
          ),
      },
      {
        path: paths.applications.application.commercial.feasibility.tools.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import(
                '@nodifi/pages/Applications/Application/Commercial/Feasibility/FeasibilityAddTool.page'
              ).then(convertModule()),
          },
          {
            path: paths.applications.application.commercial.feasibility.tools.toolType.path,
            children: [
              {
                path: paths.applications.application.commercial.feasibility.tools.toolType.create.path,
                lazy: async () =>
                  await import(
                    '@nodifi/pages/Applications/Application/Commercial/Feasibility/FeasibilityTool.page'
                  ).then(convertModule()),
              },
              {
                path: paths.applications.application.commercial.feasibility.tools.toolType.edit.path,
                lazy: async () =>
                  await import(
                    '@nodifi/pages/Applications/Application/Commercial/Feasibility/FeasibilityTool.page'
                  ).then(convertModule()),
              },
            ],
          },
        ],
      },
      {
        path: paths.applications.application.commercial.feasibility.noPrimaryEntity.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Commercial/NoPrimaryEntity.page').then(convertModule()),
      },
    ],
  },
];
