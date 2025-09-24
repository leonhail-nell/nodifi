import { AuthenticationLayout } from '@/components/Layout/AuthenticationLayout.component';
import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v6';
import { ProtectedRoute } from '@nodifi/auth';
import { clientApi } from '@nodifi/client-api';
import { ErrorBoundary, PageLoader, ReferralHubAgreementCreateErrorBoundary } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { Navigate, redirect, RouteObject, RouterProvider } from 'react-router-dom';
import { applicationsRoutes } from './applications.routes';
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

                if (userData?.user.features.canCreateReferral) {
                  return redirect(paths.newReferral.href());
                } else {
                  return redirect(paths.marketplace.href());
                }
              } catch {
                return null;
              }
            },
          },
          {
            path: paths.dashboard.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/Dashboard.page').then(convertModule()),
              },
              {
                path: paths.dashboard.referrals.referral.path,
                lazy: async () => await import('@/pages/ViewReferral.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.newReferral.path,
            lazy: async () => await import('@/pages/NewReferralWizard.page').then(convertModule()),
          },
          {
            path: paths.createCoPilot.path,
            lazy: async () => await import('@/pages/CreateCoPilot.page').then(convertModule()),
          },
          {
            path: paths.myAccount.path,
            lazy: async () => await import('@/pages/MyAccount.page').then(convertModule()),
          },
          {
            path: paths.myAccount.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/MyAccount.page').then(convertModule()),
              },
              {
                path: paths.myAccount.twoFactorSetup.path,
                lazy: async () => await import('@/pages/TwoFactorSetup.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.marketplace.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/Marketplace.page').then(convertModule()),
              },
              {
                path: paths.marketplace.agreementId.path,
                children: [
                  {
                    index: true,
                    element: <Navigate to={paths.marketplace.agreementId.agreement.path} />,
                  },
                  {
                    path: paths.marketplace.agreementId.agreement.path,
                    lazy: async () => await import('@/pages/MarketplaceCreateAgreement.page').then(convertModule()),
                    errorElement: <ReferralHubAgreementCreateErrorBoundary />,
                  },
                  {
                    path: paths.marketplace.agreementId.executed.path,
                    lazy: async () => await import('@/pages/MarketplaceAgreementExecuted.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
          {
            path: paths.reportIncident.path,
            lazy: async () => await import('@/pages/SecurityIncidentReport.page').then(convertModule()),
          },
          {
            path: paths.dataRequest.path,
            lazy: async () => await import('@/pages/DataRequest.page').then(convertModule()),
          },
          ...applicationsRoutes({ queryClient }),
        ],
      },
    ],
  },
];

export const MainRoutesProvider = ({ queryClient }: { queryClient: QueryClient }) => (
  <RouterProvider router={createBrowserRouter(mainRoutes({ queryClient }))} />
);
