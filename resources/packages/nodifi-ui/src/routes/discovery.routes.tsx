import { ConsolidatedGroupOverview, ErrorBoundary } from '@/components';
import {
  AddSpv,
  BusinessValue,
  CashFlow,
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
import { DiscoveryLoader, NodeLoader } from '@/routes';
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
          element: <NoPrimaryEntity priorToDescription={'completing the discovery'} />,
        },
      ],
    },
  ];
};
