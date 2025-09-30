import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { NoPrimaryEntity } from '../pages/CommercialLending/Discovery/NoPrimaryEntity.page';
import { FeasibilityAddTool } from '../pages/CommercialLending/Feasibility/FeasibilityAddTool.page';
import { FeasibilityIndex } from '../pages/CommercialLending/Feasibility/FeasibilityIndex.page';
import { FeasibilityTool } from '../pages/CommercialLending/Feasibility/FeasibilityTool.page';
import { FeasibilityLoader } from './loaders/FeasibilityLoader.loader';
import { FeasibilityToolLoader } from './loaders/FeasibilityToolLoader.loader';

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
          element: <NoPrimaryEntity />,
        },
      ],
    },
  ];
};
