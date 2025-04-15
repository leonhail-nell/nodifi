import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import { FeasibilityAddTool, FeasibilityIndex, FeasibilityTool, NoPrimaryEntity } from '../pages';
import { FeasibilityLoader, FeasibilityToolLoader } from './loaders';

export const feasibilityRoutes = (): RouteObject[] => {
  return [
    {
      path: 'feasibility',
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          element: (
            <FeasibilityLoader>
              <FeasibilityIndex />
            </FeasibilityLoader>
          ),
        },
        {
          path: 'tools',
          children: [
            {
              index: true,
              element: <FeasibilityAddTool />,
            },
            {
              path: ':toolType',
              children: [
                {
                  path: 'create',
                  element: <FeasibilityTool />,
                },
                {
                  path: ':calculator/edit',
                  element: (
                    <FeasibilityToolLoader>
                      <FeasibilityTool />
                    </FeasibilityToolLoader>
                  ),
                },
              ],
            },
          ],
        },
        {
          path: 'no-primary-entity',
          element: <NoPrimaryEntity description={'Please add a primary entity prior to adding feasibility tools.'} />,
        },
      ],
    },
  ];
};
