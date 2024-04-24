import { ErrorBoundary } from '@/components';
import { FeasibilityAddTool, FeasibilityIndex, FeasibilityTool } from '@/pages';
import { RouteObject } from 'react-router-dom';

export const feasibilityRoutes = (): RouteObject[] => {
  return [
    {
      path: 'feasibility',
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          element: <FeasibilityIndex />,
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
                  element: <FeasibilityTool />,
                },
              ],
            },
          ],
        },
      ],
    },
  ];
};
