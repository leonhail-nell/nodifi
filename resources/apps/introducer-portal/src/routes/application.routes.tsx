import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { ProtectedRoute } from '@nodifi/auth';
import { ApplicationErrorBoundary, AuthLayout, PageLoader } from '@nodifi/ui';
import { convertModule, validateResetPasswordTokenLoader } from '@nodifi/utils';
import { LoaderFunctionArgs, Navigate, RouteObject } from 'react-router-dom';
import { paths } from './paths';

export const applicationRoutes: RouteObject[] = [
  {
    path: paths.home.path,
    element: <Navigate to={paths.newReferral.path} />,
  },
  {
    element: <AuthLayout />,
    children: [
      {
        path: paths.login.path,
        lazy: async () => await import('@/pages/Auth/Login.page').then(convertModule()),
      },
      {
        path: paths.forgotPassword.path,
        lazy: async () => await import('@/pages/Auth/ForgotPassword.page').then(convertModule()),
      },
      {
        path: paths.twoFactorAuthentication.path,
        lazy: async () => await import('@/pages/Auth/TwoFactorAuthentication.page').then(convertModule()),
      },
      {
        path: paths.twoFactorRecovery.path,
        lazy: async () => await import('@/pages/Auth/TwoFactorRecoveryCode.page').then(convertModule()),
      },
      {
        path: paths.twoFactorSetup.path,
        lazy: async () => await import('@/pages/Auth/TwoFactorSetup.page').then(convertModule()),
      },
      {
        loader: async ({ request, params }: LoaderFunctionArgs) =>
          validateResetPasswordTokenLoader({ loginPath: paths.login.href(), request, params }),
        path: paths.resetPassword.path,
        lazy: async () => await import('@/pages/Auth/ResetPassword.page').then(convertModule()),
      },
      {
        loader: async ({ request, params }: LoaderFunctionArgs) =>
          validateResetPasswordTokenLoader({ loginPath: paths.login.href(), request, params }),
        path: paths.accountSetup.path,
        lazy: async () => await import('@/pages/Auth/AccountSetup.page').then(convertModule()),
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
