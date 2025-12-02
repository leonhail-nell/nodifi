/**
 * Shared authentication paths used across all apps
 * These paths are identical in all applications
 */
export const authPaths = {
  login: {
    path: 'login',
    href: () => '/login' as const,
  },
  forgotPassword: {
    path: 'forgot-password',
    href: () => '/forgot-password' as const,
  },
  twoFactorAuthentication: {
    path: 'two-factor-authentication',
    href: () => '/two-factor-authentication' as const,
  },
  twoFactorRecovery: {
    path: 'two-factor-recovery',
    href: () => '/two-factor-recovery' as const,
  },
  twoFactorSetup: {
    path: 'two-factor-setup',
    href: () => '/two-factor-setup' as const,
  },
  twoFactorConfirmRecoveryCodes: {
    path: 'two-factor-confirm-recovery-codes',
    href: () => '/two-factor-confirm-recovery-codes' as const,
  },
  resetPassword: {
    path: 'reset-password/:token',
    href: (token: string, email: string) => `/reset-password/${token}?email=${encodeURIComponent(email)}` as const,
  },
  accountSetup: {
    path: 'account-setup/:token',
    href: (token: string, email: string) => `/account-setup/${token}?email=${encodeURIComponent(email)}` as const,
  },
} as const;
