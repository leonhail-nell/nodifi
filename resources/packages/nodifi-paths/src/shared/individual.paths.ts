import { guarantor } from './guarantor.paths';

export const individual = {
  individual: {
    path: 'individual',
    href: (application: string) => `/v2/applications/${application}/individual` as const,
    preferencesAndPriorities: {
      path: 'preferences-and-priorities',
      href: (application?: string) => `/v2/applications/${application}/individual/preferences-and-priorities` as const,
    },
    people: {
      path: 'people',
      href: (application?: string) => `/v2/applications/${application}/individual/people` as const,
      person: {
        path: ':person',
        href: (application?: string, person?: string) =>
          `/v2/applications/${application}/individual/people/${person}` as const,
      },
      create: {
        path: 'create',
        href: (application?: string) => `/v2/applications/${application}/individual/people/create` as const,
      },
      orphans: {
        path: 'orphans',
        href: (application?: string) => `/v2/applications/${application}/individual/people/orphans` as const,
      },
    },
    income: {
      path: 'income',
      href: (application?: string) => `/v2/applications/${application}/individual/income` as const,
      person: {
        path: ':person',
        href: (application?: string, person?: string) =>
          `/v2/applications/${application}/individual/income/${person}` as const,
        create: {
          path: 'create',
          href: (application?: string, person?: string) =>
            `/v2/applications/${application}/individual/income/${person}/create` as const,
        },
        employment: {
          path: 'employment',
          href: (application: string, person: string) =>
            `/v2/applications/${application}/individual/income/${person}/employment` as const,
          create: {
            path: 'create',
            href: (application: string, person: string) =>
              `/v2/applications/${application}/individual/income/${person}/employment/create` as const,
          },
          income: {
            path: ':income',
            href: (application: string, person: string, income: string) =>
              `/v2/applications/${application}/individual/income/${person}/employment/${income}` as const,
          },
        },
        income: {
          path: ':income',
          href: (application: string, person: string, income: string) =>
            `/v2/applications/${application}/individual/income/${person}/${income}` as const,
        },
      },
    },
    assetsAndLiabilities: {
      path: 'assets-and-liabilities',
      href: (application?: string) => `/v2/applications/${application}/individual/assets-and-liabilities` as const,
      household: {
        path: 'household',
        href: (application?: string) =>
          `/v2/applications/${application}/individual/assets-and-liabilities/household` as const,
        create: {
          path: 'create',
          href: (application?: string) =>
            `/v2/applications/${application}/individual/assets-and-liabilities/household/create` as const,
        },
        asset: {
          path: ':asset',
          href: (application: string, asset: string) =>
            `/v2/applications/${application}/individual/assets-and-liabilities/household/${asset}` as const,
          kind: {
            path: ':kind',
            href: (application: string, asset: string, kind: string) =>
              `/v2/applications/${application}/individual/assets-and-liabilities/household/${asset}/${kind}` as const,
            edit: {
              path: 'edit',
              href: (application?: string, asset?: string, kind?: string) =>
                `/v2/applications/${application}/individual/assets-and-liabilities/household/${asset}/${kind}/edit` as const,
            },
          },
        },
      },
      person: {
        path: ':person',
        href: (application?: string, person?: string) =>
          `/v2/applications/${application}/individual/assets-and-liabilities/${person}` as const,
        create: {
          path: 'create',
          href: (application?: string, person?: string | boolean) =>
            `/v2/applications/${application}/individual/assets-and-liabilities/${person}/create` as const,
        },
        asset: {
          path: ':asset',
          href: (application: string, person: string, asset: string) =>
            `/v2/applications/${application}/individual/assets-and-liabilities/${person}/${asset}` as const,
          kind: {
            path: ':kind',
            href: (application: string, person: string, asset: string, kind: string) =>
              `/v2/applications/${application}/individual/assets-and-liabilities/${person}/${asset}/${kind}` as const,
            edit: {
              path: 'edit',
              href: (application?: string, person?: string, asset?: string, kind?: string) =>
                `/v2/applications/${application}/individual/assets-and-liabilities/${person}/${asset}/${kind}/edit` as const,
            },
          },
        },
      },
    },
    expenses: {
      path: 'expenses',
      href: (application?: string) => `/v2/applications/${application}/individual/expenses` as const,
      edit: {
        path: 'edit',
        href: (application: string) => `/v2/applications/${application}/individual/expenses/edit` as const,
      },
    },
    references: {
      path: 'references',
      href: (application?: string) => `/v2/applications/${application}/individual/references` as const,
      create: {
        path: 'create',
        href: (application?: string) => `/v2/applications/${application}/individual/references/create` as const,
      },
      reference: {
        path: ':reference',
        href: (application?: string, reference?: string) =>
          `/v2/applications/${application}/individual/references/${reference}` as const,
      },
    },
    ...guarantor,
  },
} as const;
