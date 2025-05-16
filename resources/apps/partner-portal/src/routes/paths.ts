export const paths = {
  home: {
    path: '/',
    href: () => '/',
  },
  dashboard: {
    path: 'dashboard',
    href: () => '/dashboard',
  },
  login: {
    path: 'login',
    href: () => '/login',
  },
  forgotPassword: {
    path: 'forgot-password',
    href: () => '/forgot-password',
  },
  twoFactorAuthentication: {
    path: 'two-factor-authentication',
    href: () => '/two-factor-authentication',
  },
  twoFactorRecovery: {
    path: 'two-factor-recovery',
    href: () => '/two-factor-recovery',
  },
  twoFactorSetup: {
    path: 'two-factor-setup',
    href: () => '/two-factor-setup',
  },
  twoFactorRecoveryCodes: {
    path: 'two-factor-recovery-codes',
    href: () => '/two-factor-recovery-codes',
  },
  resetPassword: {
    path: 'reset-password',
    href: () => '/reset-password',
  },
} as const;
