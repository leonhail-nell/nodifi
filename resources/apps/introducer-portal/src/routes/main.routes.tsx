import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v6';
import { ProtectedRoute } from '@nodifi/auth';
import { ApplicationErrorBoundary, AuthLayout, PageLoader } from '@nodifi/ui';
import { convertModule, validateResetPasswordTokenLoader } from '@nodifi/utils';
import { LoaderFunctionArgs, Navigate, RouteObject, RouterProvider } from 'react-router-dom';
import { paths } from './paths';

export const mainRoutes = (): RouteObject[] => [
  {
    path: paths.home.path,
    element: <Navigate to={paths.newReferral.path} />,
  },
  {
    element: <AuthLayout />,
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
      {
        loader: async ({ request, params }: LoaderFunctionArgs) =>
          validateResetPasswordTokenLoader({ loginPath: paths.login.href(), request, params }),
        path: paths.resetPassword.path,
        lazy: async () => await import('@/pages/Authentication/ResetPassword.page').then(convertModule()),
      },
      {
        loader: async ({ request, params }: LoaderFunctionArgs) =>
          validateResetPasswordTokenLoader({ loginPath: paths.login.href(), request, params }),
        path: paths.accountSetup.path,
        lazy: async () => await import('@/pages/Authentication/AccountSetup.page').then(convertModule()),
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
];

export const MainRoutesProvider = () => <RouterProvider router={createBrowserRouter(mainRoutes())} />;
