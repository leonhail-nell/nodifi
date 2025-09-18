export const paths = {
  home: {
    path: '/',
    href: () => '/',
  },
  accountSettings: {
    path: 'account-settings',
    href: () => '/account-settings',
    twoFactorSetup: {
      path: 'two-factor-setup',
      href: () => '/account-settings/two-factor-setup',
    },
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
  applications: {
    path: 'applications',
    href: () => `/applications` as const,
    application: {
      path: ':application',
      href: (applicationId: string) => `/applications/${applicationId}` as const,
      individual: {
        path: 'individual',
        href: (applicationId: string) => `/applications/${applicationId}/individual` as const,
        people: {
          path: 'people',
          person: {
            path: ':person',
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
            path: ':person',
            href: (applicationId: string, personId: string) =>
              `/applications/${applicationId}/individual/income/${personId}` as const,
          },
          create: {
            path: 'create',
            href: (applicationId: string, personId: string) =>
              `/applications/${applicationId}/individual/income/${personId}/create` as const,
          },
          edit: {
            path: ':income',
            href: (applicationId: string, personId: string, incomeId: string) =>
              `/applications/${applicationId}/individual/income/${personId}/${incomeId}` as const,
          },
        },
        assetsAndLiabilities: {
          path: 'assets-and-liabilities',
          household: {
            path: 'household',
            href: (applicationId: string) =>
              `/applications/${applicationId}/individual/assets-and-liabilities/household` as const,
          },
          create: {
            path: 'create',
            href: (applicationId: string) =>
              `/applications/${applicationId}/individual/assets-and-liabilities/household/create` as const,
          },
          edit: {
            path: ':asset/:kind/edit',
            href: (applicationId: string, assetOrLiabilityId: string, kindId: string) =>
              `/applications/${applicationId}/individual/assets-and-liabilities/household/${assetOrLiabilityId}/${kindId}/edit` as const,
          },
        },
        expenses: {
          path: 'expenses',
          href: (applicationId: string) => `/applications/${applicationId}/individual/expenses` as const,
        },
        bankStatements: {
          path: 'bank-statements/:hash',
          href: (applicationId: string, hashId: string) =>
            `/applications/${applicationId}/individual/bank-statements/${hashId}` as const,
        },
      },
      business: {
        path: 'business',
        href: (applicationId: string) => `/applications/${applicationId}/business` as const,
        entities: {
          path: 'entities',
          structure: {
            path: ':structure',
            href: (application: string, structure: string) =>
              `/applications/${application}/business/entities/${structure}` as const,
            node: {
              path: ':node',
              details: {
                path: 'details',
                href: (application: string, structure: string, node: string) =>
                  `/applications/${application}/business/entities/${structure}/${node}/details` as const,
              },
            },
          },
        },
      },
    },
  },
} as const;
