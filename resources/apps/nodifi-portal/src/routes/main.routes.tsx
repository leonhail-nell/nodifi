import { AuthenticationLayout } from '@/components/Layout/AuthenticationLayout.component';
import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v6';
import { ProtectedRoute } from '@nodifi/auth';
import { ApplicationErrorBoundary, PageLoader, QueryKeys, systemManagementRoutes } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { Navigate, redirect, RouteObject, RouterProvider } from 'react-router-dom';
import { applicationsRoutes } from './applications.routes';
import { authenticationRoutes } from './authentication.routes';
import { bankStatementsRoutes } from './bankStatements.routes';
import { brokerHubRoutes } from './brokerHub.routes';
import { documentCollectionRoutes } from './documentCollection.routes';
import { marketplaceRoutes } from './marketplace.routes';
import { newReferralRoutes } from './newReferral.routes';
import { paths } from './paths';
import { quotesRoutes } from './quotes.routes';
import { toolsRoutes } from './tools.routes';

export const mainRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.home.path,
    element: <Navigate to={paths.applications.path} />,
  },
  {
    element: <AuthenticationLayout />,
    children: [...authenticationRoutes()],
  },
  ...documentCollectionRoutes({ queryClient }),
  ...bankStatementsRoutes({ queryClient }),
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
        index: true,
        loader: async () => {
          queryClient.invalidateQueries({
            predicate: (query) => query.queryKey === QueryKeys.accountSettings.group.theme,
          });
          return redirect(paths.applications.href());
        },
      },
      {
        errorElement: <ApplicationErrorBoundary />,
        children: [
          {
            path: paths.equifax.path,
            loader: async () => redirect(paths.tools.equifax.href()),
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
                lazy: async () => await import('@/pages/Applications/Application/Create.page').then(convertModule()),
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
            path: paths.insights.chat.href(),
            lazy: async () => await import('@/insights/pages/Insights.page').then(convertModule()),
          },
          {
            path: paths.reportIncident.path,
            lazy: async () =>
              await import('@/pages/SystemManagement/SecurityIncidentReport.page').then(convertModule()),
          },
          {
            path: paths.commercialLendingCreditPaper.path,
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
          ...newReferralRoutes({ queryClient }),
          ...systemManagementRoutes(),
          ...brokerHubRoutes(),
          ...toolsRoutes(),
          ...quotesRoutes(),
          ...marketplaceRoutes(),
          ...applicationsRoutes(),
        ],
      },
      {
        path: '/glass-guide',
        element: <Navigate to={paths.tools.glassGuide.href()} />,
      },
      {
        path: '/abn-lookup',
        element: <Navigate to={paths.tools.abnLookup.href()} />,
      },
      {
        path: '/servicing-calculator',
        element: <Navigate to={paths.tools.servicingCalculator.href()} />,
      },
      {
        path: '/ytd-calculator',
        element: <Navigate to={paths.tools.ytdPayCalculator.href()} />,
      },
      {
        path: '/property-development-funding-worksheet',
        element: <Navigate to={paths.tools.propertyDevelopmentFundingWorksheet.href()} />,
      },
      {
        path: '/statement-of-position',
        element: <Navigate to={paths.tools.statementOfPosition.href()} />,
      },
      {
        path: '/bas-calculator',
        element: <Navigate to={paths.tools.basCalculator.href()} />,
      },
    ],
  },
];

export const MainRoutesProvider = ({ queryClient }: { queryClient: QueryClient }) => (
  <RouterProvider router={createBrowserRouter(mainRoutes({ queryClient }))} />
);
