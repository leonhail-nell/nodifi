import { AuthenticationLayout } from '@/components/Layout/AuthenticationLayout.component';
import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { ErrorLayout } from '@/components/Layout/ErrorLayout.component';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v7';
import { ensuresUnauthenticated, ProtectedRoute } from '@nodifi/auth';
import { clientApi } from '@nodifi/client-api';
import { crmLoader, CrmLoaderData } from '@nodifi/loaders';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import {
  ApplicationErrorBoundary,
  HandleViteModuleError,
  PageLoader,
  ReferralHubAgreementCreateErrorBoundary,
} from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { Navigate, redirect, RouteObject, RouterProvider } from 'react-router';
import { applicationsRoutes } from './applications.routes';
import { authenticationRoutes } from './authenticationRoutes.routes';
import { newReferralRoutes } from './newReferral.routes';

const mainRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    errorElement: <ErrorLayout />,
    element: <HandleViteModuleError />,
    children: [
      {
        path: paths.home.path,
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
            return redirect(paths.login.href());
          }
        },
      },
      {
        path: paths.clientDocumentSigned.path,
        lazy: async () => await import('@nodifi/pages/ClientDocumentSigned.page').then(convertModule()),
      },
      {
        element: <AuthenticationLayout />,
        middleware: [ensuresUnauthenticated],
        children: [...authenticationRoutes()],
      },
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
            onUnAuthenticated={<Navigate to={paths.login.href()} />}
            onAuthenticated={<DefaultLayout />}
          />
        ),
        children: [
          {
            errorElement: <ApplicationErrorBoundary />,
            children: [
              {
                path: paths.dashboard.path,
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@/pages/Dashboard.page').then(convertModule()),
                  },
                  {
                    path: paths.dashboard.referrals.referral.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Marketplace/Owned/ViewReferral.page').then(convertModule()),
                  },
                ],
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
                    lazy: async () => await import('@/pages/Authentication/TwoFactorSetup.page').then(convertModule()),
                  },
                ],
              },
              {
                path: paths.marketplace.path,
                id: paths.marketplace.path,
                loader: async () => await crmLoader({ queryClient }),
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@nodifi/pages/Marketplace/Marketplace.page').then(convertModule()),
                  },
                  {
                    path: paths.marketplace.referralHub.path,
                    children: [
                      {
                        index: true,
                        element: <Navigate to={paths.marketplace.referralHub.agreement.path} />,
                      },
                      {
                        path: paths.marketplace.referralHub.agreement.path,
                        lazy: async () => await import('@/pages/MarketplaceCreateAgreement.page').then(convertModule()),
                        errorElement: <ReferralHubAgreementCreateErrorBoundary />,
                      },
                      {
                        path: paths.marketplace.referralHub.executed.path,
                        lazy: async () =>
                          await import('@/pages/MarketplaceAgreementExecuted.page').then(convertModule()),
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
              ...newReferralRoutes({ queryClient }),
            ],
          },
        ],
      },
    ],
  },
];

export const MainRoutesProvider = ({ queryClient }: { queryClient: QueryClient }) => (
  <RouterProvider router={createBrowserRouter(mainRoutes({ queryClient }))} />
);
