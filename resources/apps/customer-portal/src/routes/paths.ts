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
          path: 'bank-statements',
          hash: {
            path: ':hash',
            href: (applicationId: string, hashId: string) =>
              `/applications/${applicationId}/individual/bank-statements/${hashId}` as const,
          },
        },
      },
      business: {
        path: 'business',
        href: (applicationId: string) => `/applications/${applicationId}/business` as const,
        entities: {
          path: 'entities',
          create: {
            path: 'create',
            href: (application: string) => `/applications/${application}/business/entities/create`,
            business: {
              path: 'business',
              href: (application: string) => `/applications/${application}/business/entities/create/business`,
            },
            individual: {
              path: 'individual',
              href: (application: string) => `/applications/${application}/business/entities/create/individual`,
            },
          },
          structure: {
            path: ':structure',
            href: (application: string, structure: string) =>
              `/applications/${application}/business/entities/${structure}` as const,
            node: {
              path: ':node',
              personCreate: {
                path: 'person/create',
                href: (application: string, structure: string, node: string) =>
                  `/applications/${application}/business/entities/${structure}/${node}/person/create`,
              },
              businessCreate: {
                path: 'business/create',
                href: (application: string, structure: string, node: string) =>
                  `/applications/${application}/business/entities/${structure}/${node}/business/create`,
              },
              details: {
                path: 'details',
                href: (application: string, structure: string, node: string) =>
                  `/applications/${application}/business/entities/${structure}/${node}/details` as const,
                person: {
                  path: 'person',
                  href: (application: string, structure: string, node: string) =>
                    `/applications/${application}/business/entities/${structure}/${node}/details/person`,
                },
                business: {
                  path: 'business',
                  href: (application: string, structure: string, node: string) =>
                    `/applications/${application}/business/entities/${structure}/${node}/details/business`,
                },
              },
              income: {
                path: 'income',
                href: (application?: string, structure?: string, node?: string) =>
                  `/applications/${application}/business/entities/${structure}/${node}/income`,
                business: {
                  path: 'business',
                  href: (application?: string, structure?: string, node?: string) =>
                    `/applications/${application}/business/entities/${structure}/${node}/income/business`,
                },
                person: {
                  path: ':person',
                  href: (application?: string, structure?: string, node?: string, person?: string) =>
                    `/applications/${application}/business/entities/${structure}/${node}/income/${person}`,
                  create: {
                    path: 'create',
                    href: (application: string, structure: string, node: string, person: string) =>
                      `/applications/${application}/business/entities/${structure}/${node}/income/${person}/create`,
                  },
                  edit: {
                    path: ':income',
                    href: (application: string, structure: string, node: string, person: string, income: string) =>
                      `/applications/${application}/business/entities/${structure}/${node}/income/${person}/${income}`,
                  },
                },
              },
              assetsAndLiabilities: {
                path: 'assets-and-liabilities',
                href: (application?: string, structure?: string, node?: string) =>
                  `/applications/${application}/business/entities/${structure}/${node}/assets-and-liabilities`,
                entity: {
                  path: ':entity',
                  href: (application: string, structure: string, node: string, entity: string) =>
                    `/applications/${application}/business/entities/${structure}/${node}/assets-and-liabilities/${entity}`,
                  create: {
                    path: 'create',
                    href: (application: string, structure: string, node: string, entity: string) =>
                      `/applications/${application}/business/entities/${structure}/${node}/assets-and-liabilities/${entity}/create`,
                  },
                  asset: {
                    path: ':asset',
                    href: (application: string, structure: string, node: string, entity: string, asset: string) =>
                      `/applications/${application}/business/entities/${structure}/${node}/assets-and-liabilities/${entity}/${asset}`,
                    kind: {
                      path: ':kind',
                      href: (
                        application: string,
                        structure: string,
                        node: string,
                        entity: string,
                        asset: string,
                        kind: string
                      ) =>
                        `/applications/${application}/business/entities/${structure}/${node}/assets-and-liabilities/${entity}/${asset}/${kind}`,
                      edit: {
                        path: 'edit',
                        href: (
                          application: string,
                          structure: string,
                          node: string,
                          entity: string,
                          asset: string,
                          kind: string
                        ) =>
                          `/applications/${application}/business/entities/${structure}/${node}/assets-and-liabilities/${entity}/${asset}/${kind}/edit`,
                      },
                    },
                  },
                },
              },
              expenses: {
                path: 'expenses',
                href: (application?: string, structure?: string, node?: string) =>
                  `/applications/${application}/business/entities/${structure}/${node}/expenses`,
              },
            },
            bankStatements: {
              path: 'bank-statements',
              hash: {
                path: ':hash',
                href: (applicationId: string, structure: string, hashId: string) =>
                  `/applications/${applicationId}/business/entities/${structure}/bank-statements/${hashId}` as const,
              },
            },
          },
        },
      },
    },
  },
} as const;
