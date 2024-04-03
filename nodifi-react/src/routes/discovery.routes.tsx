import { ConsolidatedGroupOverview, ErrorBoundary } from '@/components';
import { AddBusiness, AddPerson, AddSpv, EditDetails, NoPrimaryBorrower, RoleTree, RoleTreeLayout } from '@/pages';
import { HttpClientInterface } from '@/utils';
import { RouteObject, redirect } from 'react-router-dom';

export const discoveryRoutes = (client: HttpClientInterface): RouteObject[] => {
  return [
    {
      path: 'discovery',
      ErrorBoundary: ErrorBoundary,
      children: [
        {
          index: true,
          element: <>hello</>,
          loader: async ({ params }) => {
            const roleTreeData = await client.get<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData, unknown>(
              `applications/${params.application}/forms/role-tree`
            );

            if (roleTreeData.structures.length === 0) {
              throw redirect('./no-primary-borrower');
            }

            if (roleTreeData.structures.at(0)?.id) {
              throw redirect(`./role-tree/${roleTreeData.structures.at(0)?.id}`);
            }

            return roleTreeData;
          },
        },
        {
          path: 'role-tree',
          element: <RoleTreeLayout />,
          loader: async ({ params }) => {
            const roleTreeData = await client.get<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData, unknown>(
              `applications/${params.application}/forms/role-tree`
            );

            return roleTreeData;
          },
          children: [
            {
              index: true,
              path: ':structure',
              element: <RoleTree />,
              id: 'role-tree/:structure',
              loader: async ({ params }) => {
                const nodeData = await client.get<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData, unknown>(
                  `applications/${params.application}/forms/role-tree/${params.structure}`
                );

                return nodeData;
              },
            },
            {
              path: 'consolidated-group',
              id: 'role-tree/consolidated-group',
              element: <ConsolidatedGroupOverview />,
              loader: async ({ params }) => {
                const roleTreeData = await client.get<
                  App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData,
                  unknown
                >(`applications/${params.application}/forms/role-tree`);

                if (roleTreeData.structures.length === 0) {
                  throw redirect('../no-primary-borrower');
                }

                if (roleTreeData.structures.length === 1) {
                  throw redirect(`../${roleTreeData.structures.at(0)?.id}`);
                }

                return roleTreeData;
              },
            },
            {
              path: ':structure/:node/business/create',
              element: <AddBusiness />,
            },
            {
              path: ':structure/:node/person/create',
              element: <AddPerson />,
            },
            {
              path: ':structure/:node/details',
              element: <EditDetails />,
            },
          ],
        },
        {
          path: 'spv/create',
          element: <AddSpv />,
        },
        {
          path: 'no-primary-borrower',
          element: <NoPrimaryBorrower />,
        },
      ],
    },
  ];
};
