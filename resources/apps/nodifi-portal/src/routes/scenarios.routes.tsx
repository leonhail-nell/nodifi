import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ErrorBoundary } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router-dom';

export const scenariosRoutes = (): RouteObject[] => [
  {
    path: paths.applications.application.commercial.scenarios.path,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Commercial/Scenarios/ScenariosIndex.page').then(
            convertModule()
          ),
      },
      {
        path: paths.applications.application.commercial.scenarios.scenario.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Commercial/Scenarios/EditScenario.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.commercial.scenarios.scenario.entity.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import(
                    '@nodifi/pages/Applications/Application/Commercial/Scenarios/EditScenarioEntity.page'
                  ).then(convertModule()),
              },
              {
                path: paths.applications.application.commercial.scenarios.scenario.entity.facilities.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import(
                        '@nodifi/pages/Applications/Application/Commercial/Scenarios/SaveScenarioFacility.page'
                      ).then(convertModule()),
                  },
                  {
                    path: paths.applications.application.commercial.scenarios.scenario.entity.facilities.facility.path,
                    lazy: async () =>
                      await import(
                        '@nodifi/pages/Applications/Application/Commercial/Scenarios/SaveScenarioFacility.page'
                      ).then(convertModule()),
                  },
                ],
              },
            ],
          },
          {
            path: paths.applications.application.commercial.scenarios.scenario.create.path,
            lazy: async () =>
              await import(
                '@nodifi/pages/Applications/Application/Commercial/Scenarios/CreateScenarioEntity.page'
              ).then(convertModule()),
          },
        ],
      },
      {
        path: paths.applications.application.commercial.scenarios.noPrimaryEntity.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Commercial/NoPrimaryEntity.page').then(convertModule()),
      },
    ],
  },
];
