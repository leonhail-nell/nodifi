import { DocumentCollectionErrorBoundary } from '@/components/DocumentCollectionErrorBoundary.component';
import { AuthenticationLayout } from '@/components/Layout/AuthenticationLayout.component';
import { DefaultLayout } from '@/components/Layout/Default.component';
import { DocumentCollectionLayout } from '@/components/Layout/DocumentCollectionLayout.component';
import { convertModule } from '@/utils/convertModule';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v6';
import { ProtectedRoute } from '@nodifi/auth';
import { clientApi } from '@nodifi/client-api';
import {
  applicationRoutes,
  brokerHubRoutes,
  ErrorBoundary,
  nodifiToolsRoutes,
  PageLoader,
  quotesRoutes,
  systemManagementRoutes,
} from '@nodifi/ui';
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
            lazy: async () => await import('@/pages/AccountSettings.page').then(convertModule()),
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
                lazy: async () => await import('@/pages/NewApplication.page').then(convertModule()),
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
                lazy: async () => await import('@/pages/ViewReferral.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.newReferral.path,
            lazy: async () => await import('@/pages/NewReferralWizard.page').then(convertModule()),
          },
          ...applicationRoutes(),
          ...brokerHubRoutes(),
          ...quotesRoutes(),
          ...nodifiToolsRoutes(),
          ...systemManagementRoutes(),
        ],
      },
    ],
  },
];

export const MainRoutesProvider = ({ queryClient }: { queryClient: QueryClient }) => (
  <RouterProvider router={createBrowserRouter(mainRoutes({ queryClient }))} />
);
