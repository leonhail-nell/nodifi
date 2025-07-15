export const paths = {
  home: {
    path: '/',
    href: () => '/',
  },
  applications: {
    path: 'applications',
    href: () => '/applications',
  },
  accountSettings: {
    path: 'account-settings',
    href: () => '/account-settings',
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
    path: 'reset-password/:token',
    href: (token: string, email: string) => `/reset-password/${token}?email=${encodeURIComponent(email)}`,
  },
  accountSetup: {
    path: 'account-setup/:token',
    href: (token: string, email: string) => `/account-setup/${token}?email=${encodeURIComponent(email)}`,
  },
} as const;
