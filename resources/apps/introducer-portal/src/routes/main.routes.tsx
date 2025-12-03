import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { ErrorLayout } from '@/components/Layout/ErrorLayout.component';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v7';
import { ensuresUnauthenticated, ProtectedRoute } from '@nodifi/auth';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';
import { ApplicationErrorBoundary, AuthLayout, HandleViteModuleError, PageLoader } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { Navigate, redirect, RouteObject, RouterProvider } from 'react-router';
import { authenticationRoutes } from './authenticationRoutes.routes';

const mainRoutes = (): RouteObject[] => [
  {
    errorElement: <ErrorLayout />,
    element: <HandleViteModuleError />,
    children: [
      {
        path: paths.home.path,
        loader: () => redirect(paths.newReferral.path),
      },
      {
        element: <AuthLayout />,
        middleware: [ensuresUnauthenticated],
        children: [...authenticationRoutes()],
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
                    path: paths.dashboard.referralId.path,
                    lazy: async () => await import('@/pages/ViewReferral.page').then(convertModule()),
                  },
                ],
              },
              {
                path: paths.newReferral.path,
                lazy: async () => await import('@/pages/CreateReferral.page').then(convertModule()),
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
                    lazy: async () => await import('@/pages/TwoFactorSetup.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
        ],
      },
    ],
  },
];

export const MainRoutesProvider = () => <RouterProvider router={createBrowserRouter(mainRoutes())} />;
