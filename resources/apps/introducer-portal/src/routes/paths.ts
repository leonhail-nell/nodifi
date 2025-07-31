export const paths = {
  home: {
    path: '/',
    href: () => '/' as const,
  },
  dashboard: {
    path: 'dashboard',
    href: () => '/dashboard' as const,
    referralId: {
      path: 'referrals/:referralId',
      href: (referralId: string) => `/dashboard/referrals/${referralId}` as const,
    },
  },
  accountSettings: {
    path: 'account-settings',
    href: () => '/account-settings' as const,
    twoFactorSetup: {
      path: 'two-factor-setup',
      href: () => '/account-settings/two-factor-setup',
    },
  },
  newReferral: {
    path: 'new-referral',
    href: () => '/new-referral' as const,
  },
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
  twoFactorRecoveryCodes: {
    path: 'two-factor-recovery-codes',
    href: () => '/two-factor-recovery-codes' as const,
  },
  resetPassword: {
    path: 'reset-password/:token',
    href: (token: string, email: string) => `/reset-password/${token}?email=${encodeURIComponent(email)}` as const,
  },
  accountSetup: {
    path: 'account-setup/:token',
    href: (token: string, email: string) => `/account-setup/${token}?email=${encodeURIComponent(email)}` as const,
  },
  applications: {
    path: 'applications',
    href: () => `/applications` as const,
    application: {
      path: ':applicationId',
      href: (applicationId: string) => `/applications/${applicationId}` as const,
      individual: {
        path: 'individual',
        people: {
          path: 'people',
          person: {
            path: ':personId',
            href: (applicationId: string, personId: string) =>
              `/applications/${applicationId}/individual/people/${personId}` as const,
          },
          create: {
            path: 'create',
            href: (applicationId: string) => `/applications/${applicationId}/individual/people/create` as const,
          },
        },
        income: {
          path: 'income',
          person: {
            path: ':personId',
            href: (applicationId: string, personId: string) =>
              `/applications/${applicationId}/individual/income/${personId}` as const,
          },
        },
        assetsAndLiabilities: {
          path: 'assets-and-liabilities',
          household: {
            path: 'household',
            href: (applicationId: string) =>
              `/applications/${applicationId}/individual/assets-and-liabilities/household` as const,
          },
        },
        expenses: {
          path: 'expenses',
          href: (applicationId: string) => `/applications/${applicationId}/individual/expenses` as const,
        },
      },
    },
  },
} as const;
