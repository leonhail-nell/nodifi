import { Navigate, RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import AssetsAndLiabilitiesOverview from '../pages/CommercialAsset/AssetsAndLiabilities/AssetsAndLiabilitiesOverview.page';
import CommercialAssetExpensesIndex from '../pages/CommercialAsset/Expenses/CommercialAssetExpensesIndex.page';
import CommercialAssetIncomesIndex from '../pages/CommercialAsset/Incomes/CommercialAssetIncomesIndex.page';
import { AddSpv } from '../pages/CommercialLending/Discovery/AddSpv.page';
import { ConsolidatedGroupOverviewIndex } from '../pages/CommercialLending/Discovery/ConsolidatedGroupOverviewIndex.page';
import { BusinessValue } from '../pages/CommercialLending/Discovery/FinancialAnalysis/BusinessValue.page';
import { CashFlow } from '../pages/CommercialLending/Discovery/FinancialAnalysis/CashFlow.page';
import { FinancialAnalysisLayout } from '../pages/CommercialLending/Discovery/FinancialAnalysis/FinancialAnalysisLayout.page';
import { FundingAndDebtServicing } from '../pages/CommercialLending/Discovery/FinancialAnalysis/FundingAndDebtServicing.page';
import { IndustryAnalysis } from '../pages/CommercialLending/Discovery/FinancialAnalysis/IndustryAnalysis.page';
import { Observations } from '../pages/CommercialLending/Discovery/FinancialAnalysis/Observations.page';
import { Profitability } from '../pages/CommercialLending/Discovery/FinancialAnalysis/Profitability.page';
import { FinancialData } from '../pages/CommercialLending/Discovery/FinancialData.page';
import { NoPrimaryEntity } from '../pages/CommercialLending/Discovery/NoPrimaryEntity.page';
import { RoleTreeIndex } from '../pages/CommercialLending/Discovery/RoleTreeIndex.page';
import { RoleTreeLayout } from '../pages/CommercialLending/Discovery/RoleTreeLayout.page';
import { AddAssetsAndLiabilities } from '../pages/ConsumerAsset/AssetsAndLiabilities/AddAssetsAndLiabilities.page';
import { EditAssetsAndLiabilities } from '../pages/ConsumerAsset/AssetsAndLiabilities/EditAssetsAndLiabilities.page';
import { AddIncome } from '../pages/ConsumerAsset/Income/AddIncome.page';
import { EditIncome } from '../pages/ConsumerAsset/Income/EditIncome.page';
import RoleTreeAddBusiness from '../pages/RoleTree/RoleTreeAddBusiness.page';
import RoleTreeAddPerson from '../pages/RoleTree/RoleTreeAddPerson.page';
import RoleTreeEditBusinessDetails from '../pages/RoleTree/RoleTreeEditBusinessDetails.page';
import RoleTreeEditPersonDetails from '../pages/RoleTree/RoleTreeEditPersonDetails.page';
import { BusinessIncomeLoader } from './loaders/BusinessIncomeLoader.loader';
import { DiscoveryLoader } from './loaders/DiscoveryLoader.loader';
import { NodeLoader } from './loaders/NodeLoader.loader';
import RoleTreeEditDetailsLoader from './loaders/RoleTreeEditDetails.loader';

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
