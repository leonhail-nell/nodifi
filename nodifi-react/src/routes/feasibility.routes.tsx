import { ErrorBoundary } from '@/components';
import { FeasibilityAddTool, FeasibilityIndex, FeasibilityTool, NoPrimaryEntity } from '@/pages';
import { HttpClientInterface, updateDocumentTitle } from '@/utils';
import { RouteObject, redirect } from 'react-router-dom';

export const feasibilityRoutes = (client: HttpClientInterface): RouteObject[] => {
  return [
    {
      path: 'feasibility',
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          loader: async ({ params }) => {
            updateDocumentTitle('Credit Paper - Feasibility');

            const roleTreeData = await client.get<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData, unknown>(
              `applications/${params.application}/forms/role-tree`
            );

            if (roleTreeData.structures.length === 0) {
              throw redirect('./no-primary-entity');
            }

            throw redirect('./index');
          },
        },
        {
          path: 'index',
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
        {
          path: 'no-primary-entity',
          element: <NoPrimaryEntity priorToDescription={'adding feasibility tools'} />,
        },
      ],
    },
  ];
};
