import { AuthenticationLayout } from '@/components/Layout/AuthenticationLayout.component';
import { DefaultLayout } from '@/components/Layout/Default.component';
import { convertModule } from '@/utils/convertModule';
import { ProtectedRoute } from '@nodifi/auth';
import { clientApi } from '@nodifi/client-api';
import { applicationRoutes, ErrorBoundary, PageLoader } from '@nodifi/ui';
import { QueryClient } from '@tanstack/react-query';
import { createBrowserRouter, Navigate, redirect, RouteObject, RouterProvider } from 'react-router-dom';
import { paths } from './paths';

export const mainRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    element: <AuthenticationLayout />,
    children: [
      {
        path: paths.login.path,
        lazy: async () => await import('@/pages/Authentication/Login.page').then(convertModule()),
      },
      {
        path: paths.forgotPassword.path,
        lazy: async () => await import('@/pages/Authentication/ForgotPassword.page').then(convertModule()),
      },
      {
        path: paths.resetPassword.path,
        lazy: async () => await import('@/pages/Authentication/ResetPassword.page').then(convertModule()),
      },
      {
        path: paths.twoFactorAuthentication.path,
        lazy: async () => await import('@/pages/Authentication/TwoFactorAuthentication.page').then(convertModule()),
      },
      {
        path: paths.twoFactorRecovery.path,
        lazy: async () => await import('@/pages/Authentication/TwoFactorRecoveryCode.page').then(convertModule()),
      },
      {
        path: paths.twoFactorSetup.path,
        lazy: async () => await import('@/pages/Authentication/TwoFactorSetup.page').then(convertModule()),
      },
    ],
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
            path: paths.applications.path,
            lazy: async () => await import('@/pages/Applications.page').then(convertModule()),
          },
          {
            path: paths.afxReferral.path,
            lazy: async () => await import('@/pages/Applications.page').then(convertModule()),
          },
          {
            path: paths.quotes.path,
            lazy: async () => await import('@/pages/Applications.page').then(convertModule()),
          },
          {
            path: paths.brokerHub.path,
            lazy: async () => await import('@/pages/Applications.page').then(convertModule()),
          },
          {
            path: paths.tools.path,
            lazy: async () => await import('@/pages/Applications.page').then(convertModule()),
          },
          {
            path: paths.systemManagement.path,
            lazy: async () => await import('@/pages/Applications.page').then(convertModule()),
          },
          ...applicationRoutes(),
        ],
      },
    ],
  },
];

export const MainRoutesProvider = ({ queryClient }: { queryClient: QueryClient }) => (
  <RouterProvider router={createBrowserRouter(mainRoutes({ queryClient }))} />
);
