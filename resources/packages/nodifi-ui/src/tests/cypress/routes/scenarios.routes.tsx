import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { NoPrimaryEntity } from '../pages/CommercialLending/Discovery/NoPrimaryEntity.page';
import { CreateScenarioEntity } from '../pages/CommercialLending/Scenarios/CreateScenarioEntity.page';
import { EditScenario } from '../pages/CommercialLending/Scenarios/EditScenario.page';
import { EditScenarioEntity } from '../pages/CommercialLending/Scenarios/EditScenarioEntity.page';
import { SaveScenarioFacility } from '../pages/CommercialLending/Scenarios/SaveScenarioFacility.page';
import { ScenariosIndex } from '../pages/CommercialLending/Scenarios/ScenariosIndex.page';
import { ScenariosLoader } from './loaders/ScenariosLoader.loader';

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
                  element: <EditScenarioEntity />,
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
          element: <NoPrimaryEntity />,
        },
      ],
    },
  ];
};
