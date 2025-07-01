import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { convertModule } from '@/utils/convertModule';
import { ProtectedRoute } from '@nodifi/auth';
import { ApplicationErrorBoundary, AuthLayout, GroupSettingsPage, PageLoader } from '@nodifi/ui';
import { Navigate, RouteObject } from 'react-router-dom';
import { validateResetPasswordTokenLoader } from './loaders/validateResetPasswordTokenLoader';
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
        lazy: async () => await import('@/pages/Login.page').then(convertModule()),
      },
      {
        path: paths.forgotPassword.path,
        lazy: async () => await import('@/pages/ForgotPassword.page').then(convertModule()),
      },
      {
        path: paths.twoFactorAuthentication.path,
        lazy: async () => await import('@/pages/TwoFactorAuthentication.page').then(convertModule()),
      },
      {
        path: paths.twoFactorRecovery.path,
        lazy: async () => await import('@/pages/TwoFactorRecoveryCode.page').then(convertModule()),
      },
      {
        path: paths.twoFactorSetup.path,
        lazy: async () => await import('@/pages/TwoFactorSetup.page').then(convertModule()),
      },
      {
        loader: validateResetPasswordTokenLoader,
        path: paths.resetPassword.path,
        lazy: async () => await import('@/pages/ResetPassword.page').then(convertModule()),
      },
      {
        loader: validateResetPasswordTokenLoader,
        path: paths.accountSetup.path,
        lazy: async () => await import('@/pages/AccountSetup.page').then(convertModule()),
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
            path: paths.accountSettings.path,
            lazy: async () => await import('@/pages/AccountSettings.page').then(convertModule()),
          },
          {
            path: paths.newReferral.path,
            lazy: async () => await import('@/pages/CreateReferral.page').then(convertModule()),
          },
          {
            path: 'settings',
            element: <GroupSettingsPage />,
          },
        ],
      },
    ],
  },
];
