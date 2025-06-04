export const paths = {
  home: {
    path: '/',
    href: () => '/',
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
  applications: {
    path: 'applications',
    href: () => '/applications',
  },
  afxReferral: {
    path: 'afx-referral',
    href: () => '/afx-referral',
  },
  quotes: {
    path: 'quotes',
    href: () => '/quotes',
  },
  brokerHub: {
    path: 'broker-hub',
    href: () => '/broker-hub',
  },
  tools: {
    path: 'tools',
    href: () => '/tools',
  },
  systemManagement: {
    path: 'system-management',
    href: () => '/system-management',
  },
} as const;
