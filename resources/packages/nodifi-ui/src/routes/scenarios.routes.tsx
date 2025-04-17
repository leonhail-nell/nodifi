import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import {
  CreateScenarioEntity,
  EditScenario,
  EditScenarioEntityPage,
  NoPrimaryEntity,
  SaveScenarioFacility,
  ScenariosIndex,
} from '../pages';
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
              children: [
                {
                  index: true,
                  element: <EditScenarioEntityPage />,
                },
                {
                  path: 'facilities',
                  children: [
                    {
                      index: true,
                      element: <SaveScenarioFacility />,
                    },
                    {
                      path: ':facility',
                      element: <SaveScenarioFacility />,
                    },
                  ],
                },
              ],
            },
            {
              path: 'create',
              element: <CreateScenarioEntity />,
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
