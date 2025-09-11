import { Navigate, RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import {
  AddAssetsAndLiabilities,
  AddIncome,
  AddSpv,
  AssetsAndLiabilitiesOverview,
  BusinessValue,
  CashFlow,
  CommercialAssetExpensesIndex,
  CommercialAssetIncomesIndex,
  ConsolidatedGroupOverviewIndex,
  EditAssetsAndLiabilities,
  EditIncome,
  FinancialAnalysisLayout,
  FinancialData,
  FundingAndDebtServicing,
  IndustryAnalysis,
  NoPrimaryEntity,
  Observations,
  Profitability,
  RoleTreeAddBusiness,
  RoleTreeAddPerson,
  RoleTreeEditBusinessDetails,
  RoleTreeEditDetailsLoader,
  RoleTreeEditPersonDetails,
  RoleTreeIndex,
  RoleTreeLayout,
} from '../pages';
import { BusinessIncomeLoader } from './loaders/BusinessIncomeLoader.loader';
import { DiscoveryLoader } from './loaders/DiscoveryLoader.loader';
import { NodeLoader } from './loaders/NodeLoader.loader';

export const discoveryRoutes = (): RouteObject[] => {
  return [
    {
      path: 'discovery',
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          element: <DiscoveryLoader />,
        },
        {
          path: 'role-tree',
          element: <RoleTreeLayout />,
          children: [
            {
              path: ':structure',
              children: [
                {
                  index: true,
                  element: <RoleTreeIndex allowDeleteNode={false} />,
                },
                {
                  path: ':node',
                  element: <NodeLoader />,
                  children: [
                    {
                      index: true,
                      element: <Navigate to={'./details'} />,
                    },
                    {
                      path: 'details',
                      children: [
                        {
                          index: true,
                          element: <RoleTreeEditDetailsLoader />,
                        },
                        {
                          path: 'person',
                          element: <RoleTreeEditPersonDetails />,
                        },
                        {
                          path: 'business',
                          element: <RoleTreeEditBusinessDetails />,
                        },
                      ],
                    },
                    {
                      path: 'financial-data',
                      element: <FinancialData />,
                    },
                    {
                      path: 'person/create',
                      element: <RoleTreeAddPerson />,
                    },
                    {
                      path: 'business/create',
                      element: <RoleTreeAddBusiness />,
                    },
                    {
                      path: 'financial-analysis',
                      element: <FinancialAnalysisLayout />,
                      children: [
                        {
                          index: true,
                          element: <Navigate to={'./profitability'} />,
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
                    {
                      path: 'income',
                      children: [
                        {
                          index: true,
                          element: <BusinessIncomeLoader />,
                        },
                        {
                          path: ':person',
                          children: [
                            {
                              index: true,
                              element: <CommercialAssetIncomesIndex />,
                            },
                            {
                              path: 'create',
                              children: [
                                {
                                  index: true,
                                  element: <AddIncome />,
                                },
                              ],
                            },
                            {
                              path: 'employment',
                              children: [
                                {
                                  path: 'create',
                                  element: <AddIncome />,
                                },
                                {
                                  path: ':income',
                                  element: <EditIncome />,
                                },
                              ],
                            },
                            {
                              path: ':income',
                              children: [
                                {
                                  index: true,
                                  element: <EditIncome />,
                                },
                              ],
                            },
                          ],
                        },
                      ],
                    },
                    {
                      path: 'assets-and-liabilities',
                      children: [
                        {
                          index: true,
                          element: <AssetsAndLiabilitiesOverview />,
                        },
                        {
                          path: ':node',
                          children: [
                            {
                              path: 'create',
                              element: <AddAssetsAndLiabilities />,
                            },
                            {
                              path: ':asset',
                              children: [
                                {
                                  path: ':kind',
                                  children: [
                                    {
                                      path: 'edit',
                                      element: <EditAssetsAndLiabilities />,
                                    },
                                  ],
                                },
                              ],
                            },
                          ],
                        },
                      ],
                    },
                    {
                      path: 'expenses',
                      children: [
                        {
                          index: true,
                          element: <CommercialAssetExpensesIndex />,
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
              children: [
                {
                  index: true,
                  element: <ConsolidatedGroupOverviewIndex />,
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
                      element: <Navigate to={'./profitability'} />,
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
          element: <NoPrimaryEntity />,
        },
      ],
    },
  ];
};
