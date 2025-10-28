import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule } from '@nodifi/utils';
import { validateResetPasswordTokenLoader } from '@nodifi/utils/src/validateResetPasswordTokenLoader';
import { LoaderFunctionArgs } from 'react-router-dom';

export const authenticationRoutes = () => [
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
];
