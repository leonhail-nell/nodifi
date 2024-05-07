import { ConsolidatedGroupOverview, ErrorBoundary } from '@/components';
import {
  AddBusiness,
  AddPerson,
  AddSpv,
  BusinessValue,
  CashFlow,
  EditDetails,
  FinancialAnalysisLayout,
  FinancialData,
  FundingAndDebtServicing,
  IndustryAnalysis,
  NoPrimaryEntity,
  Observations,
  Profitability,
  RoleTree,
  RoleTreeLayout,
} from '@/pages';
import { HttpClientInterface, updateDocumentTitle } from '@/utils';
import { RouteObject, redirect } from 'react-router-dom';

export const discoveryRoutes = (client: HttpClientInterface): RouteObject[] => {
  return [
    {
      path: 'discovery',
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          loader: async ({ params }) => {
            updateDocumentTitle('Credit Paper - Discovery');

            const roleTreeData = await client.get<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData, unknown>(
              `applications/${params.application}/forms/role-tree`
            );

            if (roleTreeData.structures.length === 0) {
              throw redirect('./no-primary-entity');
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
              loader: async () => {
                return redirect('../');
              },
            },
            {
              path: ':structure',
              loader: async ({ params }) => {
                const nodeData = await client.get<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData, unknown>(
                  `applications/${params.application}/forms/role-tree/${params.structure}`
                );

                return nodeData;
              },
              children: [
                {
                  index: true,
                  loader: async ({ params }) => {
                    const nodeData = await client.get<
                      App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData,
                      unknown
                    >(`applications/${params.application}/forms/role-tree/${params.structure}`);

                    return nodeData;
                  },
                  element: <RoleTree />,
                },
                {
                  path: ':node',
                  children: [
                    {
                      index: true,
                      loader: () => redirect('./details'),
                    },
                    {
                      path: 'details',
                      element: <EditDetails />,
                    },
                    {
                      path: 'financial-data',
                      element: <FinancialData />,
                    },
                    {
                      path: 'person/create',
                      element: <AddPerson />,
                    },
                    {
                      path: 'business/create',
                      element: <AddBusiness />,
                    },
                    {
                      path: 'financial-analysis',
                      element: <FinancialAnalysisLayout />,
                      children: [
                        {
                          index: true,
                          loader: () => redirect('./profitability'),
                        },
                        {
                          path: 'profitability',
                          element: <Profitability />,
                        },
                        {
                          path: 'cash-flow',
                          element: <CashFlow />,
                        },
                        {
                          path: 'funding-debt-servicing',
                          element: <FundingAndDebtServicing />,
                        },
                        {
                          path: 'business-value',
                          element: <BusinessValue />,
                        },
                        {
                          path: 'industry-analysis',
                          element: <IndustryAnalysis />,
                        },
                        {
                          path: 'observations',
                          element: <Observations />,
                        },
                      ],
                    },
                  ],
                },
              ],
            },
            {
              path: 'consolidated-group',
              id: 'role-tree/consolidated-group',
              loader: async ({ params }) => {
                const roleTreeData = await client.get<
                  App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData,
                  unknown
                >(`applications/${params.application}/forms/role-tree`);

                if (roleTreeData.structures.length === 0) {
                  throw redirect('../no-primary-entity');
                }

                if (roleTreeData.structures.length === 1) {
                  throw redirect(`../${roleTreeData.structures.at(0)?.id}`);
                }

                return roleTreeData;
              },
              children: [
                {
                  index: true,
                  element: <ConsolidatedGroupOverview />,
                },
                {
                  path: 'financial-data',
                  element: <FinancialData />,
                },
                {
                  path: 'financial-analysis',
                  element: <FinancialAnalysisLayout />,
                  children: [
                    {
                      index: true,
                      loader: () => redirect('./profitability'),
                    },
                    {
                      path: 'profitability',
                      element: <Profitability />,
                    },
                    {
                      path: 'cash-flow',
                      element: <CashFlow />,
                    },
                    {
                      path: 'funding-debt-servicing',
                      element: <FundingAndDebtServicing />,
                    },
                    {
                      path: 'business-value',
                      element: <BusinessValue />,
                    },
                    {
                      path: 'industry-analysis',
                      element: <IndustryAnalysis />,
                    },
                    {
                      path: 'observations',
                      element: <Observations />,
                    },
                  ],
                },
              ],
            },
          ],
        },
        {
          path: 'spv/create',
          element: <AddSpv />,
        },
        {
          path: 'no-primary-entity',
          element: <NoPrimaryEntity priorToDescription={'completing the discovery'} />,
        },
      ],
    },
  ];
};
