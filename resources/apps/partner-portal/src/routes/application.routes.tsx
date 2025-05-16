import { convertModule } from '@/utils/convertModule';
import { ProtectedRoute } from '@nodifi/auth';
import { PageLoader } from '@nodifi/ui';
import { Navigate, Outlet } from 'react-router-dom';
import { paths } from './paths';

export const applicationRoutes = [
  {
    path: paths.home.path,
    element: <Navigate to={paths.dashboard.path} />,
  },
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
    path: paths.resetPassword.path,
    lazy: async () => await import('@/pages/ResetPassword.page').then(convertModule()),
  },
  {
    element: (
      <ProtectedRoute
        onLoading={<PageLoader isLoading />}
        onUnAuthenticated={<Navigate to={paths.login.href()} />}
        onAuthenticated={<Outlet />}
      />
    ),
    children: [
      {
        path: paths.dashboard.path,
        lazy: async () => await import('@/pages/Dashboard.page').then(convertModule()),
      },
    ],
  },
];
