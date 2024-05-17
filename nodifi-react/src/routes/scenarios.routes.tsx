import { ErrorBoundary } from '@/components';
import { EditScenario, EditScenarioEntity, NoPrimaryEntity, ScenariosIndex } from '@/pages';
import { HttpClientInterface, updateDocumentTitle } from '@/utils';
import { RouteObject, redirect } from 'react-router-dom';

export const scenariosRoutes = (client: HttpClientInterface): RouteObject[] => {
  return [
    {
      path: 'scenarios',
      errorElement: <ErrorBoundary />,
      children: [
        {
          loader: async ({ params }) => {
            updateDocumentTitle('Credit Paper - Scenarios');

            const roleTreeData = await client.get<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData, unknown>(
              `applications/${params.application}/forms/role-tree`
            );

            if (roleTreeData.structures.length === 0) {
              throw redirect('./no-primary-entity');
            }

            return true;
          },
          index: true,
          element: <ScenariosIndex />,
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
          element: <NoPrimaryEntity priorToDescription={'adding a scenario'} />,
        },
      ],
    },
  ];
};
