import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule } from '@nodifi/utils';
import { validateResetPasswordTokenLoader } from '@nodifi/utils/src/validateResetPasswordTokenLoader';
import { LoaderFunctionArgs } from 'react-router';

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
    path: paths.twoFactorConfirmRecoveryCodes.path,
    lazy: async () =>
      await import('@/pages/Authentication/TwoFactorRecoveryCodesConfirmation.page').then(convertModule()),
  },
  {
    loader: async (args: LoaderFunctionArgs) =>
      validateResetPasswordTokenLoader({ ...args, loginPath: paths.login.href() }),
    path: paths.resetPassword.path,
    lazy: async () => await import('@/pages/Authentication/ResetPassword.page').then(convertModule()),
  },
  {
    loader: async (args: LoaderFunctionArgs) =>
      validateResetPasswordTokenLoader({ ...args, loginPath: paths.login.href() }),
    path: paths.accountSetup.path,
    lazy: async () => await import('@/pages/Authentication/AccountSetup.page').then(convertModule()),
  },
];
