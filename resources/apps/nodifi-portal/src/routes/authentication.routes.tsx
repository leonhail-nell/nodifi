import { convertModule } from '@/utils/convertModule';
import { paths } from './paths';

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
];
