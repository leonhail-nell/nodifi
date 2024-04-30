import { EditScenario, EditScenarioEntity, ScenariosIndex } from '@/pages';
import { updateDocumentTitle } from '@/utils';
import { RouteObject } from 'react-router-dom';

export const scenariosRoutes = (): RouteObject[] => {
  return [
    {
      path: 'scenarios',
      children: [
        {
          index: true,
          element: <ScenariosIndex />,
          loader: () => updateDocumentTitle('Credit Paper - Scenarios'),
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
      ],
    },
  ];
};
