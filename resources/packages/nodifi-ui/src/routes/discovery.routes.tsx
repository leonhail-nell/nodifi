import { ConsolidatedGroupOverview, ErrorBoundary } from '@/components';
import {
  AddAssetsAndLiabilities,
  AddEmployment,
  AddIncome,
  AddSpv,
  AssetsAndLiabilitiesOverview,
  BusinessValue,
  CashFlow,
  CommercialAssetExpensesIndex,
  CommercialAssetIncomesIndex,
  EditAssetsAndLiabilities,
  EditEmployment,
  EditIncome,
  FinancialAnalysisLayout,
  FinancialData,
  FundingAndDebtServicing,
  IndustryAnalysis,
  NoPrimaryEntity,
  Observations,
  Profitability,
  RoleTree,
  RoleTreeAddBusiness,
  RoleTreeAddPerson,
  RoleTreeEditDetails,
  RoleTreeLayout,
} from '@/pages';
import { BusinessIncomeLoader, DiscoveryLoader, NodeLoader } from '@/routes';
import { Navigate, RouteObject } from 'react-router-dom';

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
                  element: <RoleTree allowDeleteNode={false} />,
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
                      element: <RoleTreeEditDetails />,
                    },
                    {
                      path: 'financial-data',
                      element: <FinancialData />,
                    },
                    {
                      path: 'person/create',
                      element: <RoleTreeAddPerson backButtonProps={{ to: '../../', label: 'Discovery' }} />,
                    },
                    {
                      path: 'business/create',
                      element: <RoleTreeAddBusiness backButtonProps={{ to: '../../', label: 'Discovery' }} />,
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
                              element: (
                                <CommercialAssetIncomesIndex
                                  nextButtonProps={{ to: '../../assets-and-liabilities' }}
                                  backButtonProps={{ to: '../../details' }}
                                />
                              ),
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
                                  element: <AddEmployment />,
                                },
                                {
                                  path: ':income',
                                  element: <EditEmployment />,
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
                              element: <AddAssetsAndLiabilities isCommercial backButtonProps={{ to: '../../' }} />,
                            },
                            {
                              path: ':asset',
                              children: [
                                {
                                  path: ':kind',
                                  children: [
                                    {
                                      path: 'edit',
                                      element: (
                                        <EditAssetsAndLiabilities
                                          isCommercial
                                          backButtonProps={{ to: '../../../../' }}
                                        />
                                      ),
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
                          element: (
                            <CommercialAssetExpensesIndex backButtonProps={{ to: '../assets-and-liabilities' }} />
                          ),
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
          element: <AddSpv backButtonProps={{ label: 'Discovery' }} />,
        },
        {
          path: 'no-primary-entity',
          element: (
            <NoPrimaryEntity description={'Please add a primary entity prior to completing the discovery step.'} />
          ),
        },
      ],
    },
  ];
};
