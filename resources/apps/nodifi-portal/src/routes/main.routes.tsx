import { AuthenticationLayout } from '@/components/Layout/AuthenticationLayout.component';
import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { ErrorLayout } from '@/components/Layout/ErrorLayout.component';
import { UnauthenticatedRedirect } from '@/components/UnauthenticatedRedirect.component';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v7';
import { ensuresUnauthenticated, ProtectedRoute } from '@nodifi/auth';
import { crmLoader, CrmLoaderData, redirectsLegacyV2Routes } from '@nodifi/loaders';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ApplicationErrorBoundary, BrokerHubProvider, HandleViteModuleError, PageLoader } from '@nodifi/ui';
import { convertModule, queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect, RouteObject, RouterProvider } from 'react-router';
import { applicationsRoutes } from './applications.routes';
import { authenticationRoutes } from './authentication.routes';
import { bankStatementsRoutes } from './bankStatements.routes';
import { brokerHubRoutes } from './brokerHub.routes';
import { dashboardRoutes } from './dashboard.routes';
import { documentCollectionRoutes } from './documentCollection.routes';
import { equifaxRoutes } from './equifax.routes';
import { groupsRoutes } from './groups.routes';
import { individualsRoutes } from './individuals.routes';
import { marketplaceRoutes } from './marketplace.routes';
import { newReferralRoutes } from './newReferral.routes';
import { nodifiCRMRedirectRoutes } from './nodifiCRMRedirect.routes';
import { organisationsRoutes } from './organisations.routes';
import { quotesRoutes } from './quotes.routes';
import { systemManagementRoutes } from './systemManagement.routes';
import { toolsRoutes } from './tools.routes';

const mainRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    errorElement: <ErrorLayout />,
    element: <HandleViteModuleError />,
    middleware: [redirectsLegacyV2Routes],
    children: [
      {
        // Catch-all for legacy /v2/* URLs — parent middleware redirects before this renders
        path: 'v2/*',
      },
      {
        path: paths.embedUnauthenticated.path,
        lazy: async () => await import('../pages/UnauthenticatedEmbed.page').then(convertModule()),
      },
      {
        path: paths.home.path,
        loader: () => redirect(paths.applications.href()),
      },
      {
        element: <AuthenticationLayout />,
        middleware: [ensuresUnauthenticated],
        children: [...authenticationRoutes()],
      },
      {
        path: paths.clientDocumentSigned.path,
        lazy: async () => await import('@nodifi/pages/ClientDocumentSigned.page').then(convertModule()),
      },
      ...documentCollectionRoutes({ queryClient }),
      ...bankStatementsRoutes({ queryClient }),
      {
        loader: async () => await crmLoader({ queryClient }),
        handle: ({ isCRM, isImpersonating }: CrmLoaderData) => ({
          showActionBar: isImpersonating || !isCRM,
          showApplicationBar: false,
          showNavigation: isImpersonating || !isCRM,
        }),
        element: (
          <ProtectedRoute
            onLoading={<PageLoader isLoading />}
            onUnAuthenticated={<UnauthenticatedRedirect />}
            onAuthenticated={<DefaultLayout />}
          />
        ),
        children: [
          {
            index: true,
            loader: async () => {
              queryClient.invalidateQueries({
                predicate: (query) => query.queryKey === queryKeys.accountSettings.group.theme,
              });
              return redirect(paths.applications.href());
            },
          },
          {
            errorElement: <ApplicationErrorBoundary />,
            children: [
              {
                path: paths.interactions.path,
                lazy: async () => await import('../pages/Interactions/Console.page').then(convertModule()),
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
                    lazy: async () =>
                      await import('@nodifi/pages/AccountSettings/TwoFactorSetup.page').then(convertModule()),
                  },
                ],
              },
              {
                path: paths.applications.path,
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@nodifi/pages/Applications/Deals.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.create.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Create.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.createDeal.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/CreateDeal.page').then(convertModule()),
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
                      await import('@nodifi/pages/AfxReferrals/Referrals/ViewReferral.page').then(convertModule()),
                  },
                ],
              },
              {
                path: paths.reportIncident.path,
                lazy: async () =>
                  await import('@nodifi/pages/SystemManagement/SecurityIncidentReport.page').then(convertModule()),
              },
              {
                id: paths.commercialLendingCreditPaper.path,
                path: paths.commercialLendingCreditPaper.path,
                loader: async () => await crmLoader({ queryClient }),
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@/pages/CommercialLendingIndex.page').then(convertModule()),
                  },
                  {
                    path: paths.commercialLendingCreditPaper.create.path,
                    lazy: async () => await import('@/pages/CreateCreditPaper.page').then(convertModule()),
                  },
                ],
              },
              {
                path: paths.knowledge.path,
                element: <BrokerHubProvider />,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/BrokerHub/AssetFinanceKnowledge.page').then(convertModule()),
                  },
                ],
              },
              {
                path: paths.systemNotices.path,
                lazy: async () => await import('@/pages/SystemNotices.page').then(convertModule()),
              },
              ...equifaxRoutes(),
              ...dashboardRoutes({ queryClient }),
              ...newReferralRoutes({ queryClient }),
              ...systemManagementRoutes(),
              ...brokerHubRoutes({ queryClient }),
              ...toolsRoutes({ queryClient }),
              ...quotesRoutes(),
              ...marketplaceRoutes({ queryClient }),
              ...applicationsRoutes({ queryClient }),
              ...groupsRoutes(),
              ...individualsRoutes({ queryClient }),
              ...organisationsRoutes(),
            ],
          },
          ...nodifiCRMRedirectRoutes(),
        ],
      },
    ],
  },
];

export const MainRoutesProvider = ({ queryClient }: { queryClient: QueryClient }) => (
  <RouterProvider router={createBrowserRouter(mainRoutes({ queryClient }))} />
);
