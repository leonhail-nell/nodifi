import { ErrorBoundary } from '@/components';
import { EditScenario, EditScenarioEntity, NoPrimaryEntity, ScenariosIndex } from '@/pages';
import { RouteObject } from 'react-router-dom';
import { ScenariosLoader } from './loaders';

export const scenariosRoutes = (): RouteObject[] => {
  return [
    {
      path: 'scenarios',
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          element: (
            <ScenariosLoader>
              <ScenariosIndex />
            </ScenariosLoader>
          ),
        },
        {
          path: ':scenario',
          children: [
            {
              index: true,
              element: <EditScenario />,
            },
            {
              path: ':entity',
              element: <EditScenarioEntity />,
            },
            {
              path: 'create',
              element: <EditScenarioEntity />,
            },
          ],
        },
        {
          path: 'no-primary-entity',
          element: <NoPrimaryEntity description={'Please add a primary entity prior to adding a scenario.'} />,
        },
      ],
    },
  ];
};
