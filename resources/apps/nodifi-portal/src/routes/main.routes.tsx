import { DocumentCollectionErrorBoundary } from '@/components/DocumentCollectionErrorBoundary.component';
import { AuthenticationLayout } from '@/components/Layout/AuthenticationLayout.component';
import { DefaultLayout } from '@/components/Layout/Default.component';
import { DocumentCollectionLayout } from '@/components/Layout/DocumentCollectionLayout.component';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v6';
import { ProtectedRoute } from '@nodifi/auth';
import { clientApi } from '@nodifi/client-api';
import {
  applicationRoutes,
  BrokerHubProvider,
  equifaxRoutes,
  ErrorBoundary,
  PageLoader,
  quotesRoutes,
} from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { Navigate, redirect, RouteObject, RouterProvider } from 'react-router-dom';
import { authenticationRoutes } from './authentication.routes';
import { documentCollectionRoutes } from './documentCollection.routes';
import { paths } from './paths';

export const mainRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    element: <AuthenticationLayout />,
    children: [...authenticationRoutes()],
  },
  {
    element: <DocumentCollectionLayout />,
    errorElement: <DocumentCollectionErrorBoundary />,
    children: [...documentCollectionRoutes({ queryClient })],
  },
  {
    element: (
      <ProtectedRoute
        onLoading={<PageLoader isLoading />}
        onUnAuthenticated={<Navigate to={paths.login.href()} />}
        onAuthenticated={<DefaultLayout />}
      />
    ),
    children: [
      {
        errorElement: <ErrorBoundary />,
        children: [
          {
            path: '/',
            loader: async () => {
              try {
                const userData = await queryClient.fetchQuery<{
                  user: App.Data.UserData;
                  tenant: App.Data.TenantData;
                }>({
                  queryKey: ['users', 'current-user'],
                  queryFn: () => clientApi.get('users/current-user'),
                });

                if (userData) {
                  return redirect(paths.applications.href());
                }
              } catch {
                return null;
              }
            },
          },
          {
            path: paths.accountSettings.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/AccountSettings.page').then(convertModule()),
              },
              {
                path: paths.accountSettings.twoFactorSetup.path,
                lazy: async () => await import('@/pages/AccountSettings/TwoFactorSetup.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.applications.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/Applications.page').then(convertModule()),
              },
              {
                path: paths.applications.create.path,
                lazy: async () => await import('@/pages/Applications/Create.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.afxReferrals.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/AfxReferrals.page').then(convertModule()),
              },
              {
                path: paths.afxReferrals.referrals.referral.path,
                lazy: async () =>
                  await import('@/pages/AfxReferrals/Referrals/ViewReferral.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.newReferral.path,
            lazy: async () => await import('@/pages/NewReferralWizard.page').then(convertModule()),
          },
          {
            path: paths.brokerHub.path,
            errorElement: <ErrorBoundary />,
            element: <BrokerHubProvider />,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/BrokerHub/BrokerHub.page').then(convertModule()),
              },
              {
                path: paths.brokerHub.lmgAssetFinanceKnowledge.path,
                lazy: async () => await import('@/pages/BrokerHub/AssetFinanceKnowledge.page').then(convertModule()),
              },
              {
                path: paths.brokerHub.lmgCommercialFinanceKnowledge.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import(
                        '@/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceKnowledge.page'
                      ).then(convertModule()),
                  },
                  {
                    path: paths.brokerHub.lmgCommercialFinanceKnowledge.lmgAssetFinanceKnowledgeIndustry.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import(
                            '@/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceIndustryKnowledge.page'
                          ).then(convertModule()),
                      },
                      {
                        path: paths.brokerHub.lmgCommercialFinanceKnowledge.lmgAssetFinanceKnowledgeIndustry.industry
                          .path,
                        lazy: async () =>
                          await import(
                            '@/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceIndustryKnowledge.page'
                          ).then(convertModule()),
                      },
                    ],
                  },
                ],
              },
              {
                path: paths.brokerHub.lenderResources.path,
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@/pages/BrokerHub/LenderResources.page').then(convertModule()),
                  },
                  {
                    path: paths.brokerHub.lenderResources.lender.path,
                    lazy: async () =>
                      await import('@/pages/BrokerHub/LenderResourcesSingle.page').then(convertModule()),
                  },
                ],
              },
              {
                path: paths.brokerHub.brokerResources.path,
                lazy: async () => await import('@/pages/BrokerHub/BrokerResources.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.systemManagement.path,
            lazy: async () => await import('@/pages/SystemManagement/SystemManagementTools.page').then(convertModule()),
            children: [
              {
                path: paths.systemManagement.integrations.path,
                lazy: async () =>
                  await import('@/pages/SystemManagement/IntegrationSettings.page').then(convertModule()),
              },
              {
                path: paths.systemManagement.groupSettings.path,
                lazy: async () => await import('@/pages/SystemManagement/GroupSettings.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.tools.path,
            lazy: async () => await import('@/pages/Tools/MyCRMTools.page').then(convertModule()),
            children: [
              {
                path: paths.tools.glassGuide.path,
                lazy: async () => await import('@/pages/Tools/GlassGuide.page').then(convertModule()),
              },
              {
                path: paths.tools.abnLookup.path,
                lazy: async () => await import('@/pages/Tools/AbnLookup.page').then(convertModule()),
              },
              {
                path: paths.tools.servicingCalculator.path,
                lazy: async () => await import('@/pages/Tools/ServiceabilityCalculator.page').then(convertModule()),
              },
              {
                path: paths.tools.ytdPayCalculator.path,
                lazy: async () => await import('@/pages/Tools/YTDPayCalculator.page').then(convertModule()),
              },
              {
                path: paths.tools.propertyDevelopmentFundingWorksheet.path,
                lazy: async () =>
                  await import('@/pages/Tools/PropertyDevelopmentFundingWorksheet.page').then(convertModule()),
              },
              {
                path: paths.tools.weightedAverageLeaseExpiry.path,
                lazy: async () => await import('@/pages/Tools/WeightedAverageLeaseExpiry.page').then(convertModule()),
              },
              {
                path: paths.tools.statementOfPosition.path,
                lazy: async () => await import('@/pages/Tools/StatementOfPosition.page').then(convertModule()),
              },
              {
                path: paths.tools.basCalculator.path,
                lazy: async () => await import('@/pages/Tools/BASCalculator.page').then(convertModule()),
              },
              ...equifaxRoutes(),
            ],
          },
          ...applicationRoutes(),
          ...quotesRoutes(),
        ],
      },
    ],
  },
];

export const MainRoutesProvider = ({ queryClient }: { queryClient: QueryClient }) => (
  <RouterProvider router={createBrowserRouter(mainRoutes({ queryClient }))} />
);
