export const individual = {
  individual: {
    path: 'individual',
    href: (application: string) => `/v2/applications/${application}/individual` as const,
    preferencesAndPriorities: {
      path: 'preferences-and-priorities',
      href: (application: string) => `/v2/applications/${application}/individual/preferences-and-priorities` as const,
    },
    people: {
      path: 'people',
      href: (application: string) => `/v2/applications/${application}/individual/people` as const,
      person: {
        path: ':person',
        href: (application: string, person: string) =>
          `/v2/applications/${application}/individual/people/${person}` as const,
      },
      create: {
        path: 'create',
        href: (application: string) => `/v2/applications/${application}/individual/people/create` as const,
      },
    },
    income: {
      path: 'income',
      href: (application?: string) => `/v2/applications/${application}/individual/income` as const,
      person: {
        path: ':person',
        href: (application: string, person: string) =>
          `/v2/applications/${application}/individual/income/${person}` as const,
        create: {
          path: 'create',
          href: (application: string, person: string) =>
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
        href: (application: string) => `/v2/applications/${application}/individual/household` as const,
        create: {
          path: 'create',
          href: (application: string) => `/v2/applications/${application}/individual/household/create` as const,
        },
        asset: {
          path: ':asset',
          href: (application: string, asset: string) =>
            `/v2/applications/${application}/individual/household/${asset}` as const,
          kind: {
            path: ':kind',
            href: (application: string, asset: string, kind: string) =>
              `/v2/applications/${application}/individual/household/${asset}/${kind}` as const,
            edit: {
              path: 'edit',
              href: (application: string, asset: string, kind: string) =>
                `/v2/applications/${application}/individual/household/${asset}/${kind}/edit` as const,
            },
          },
        },
      },
      person: {
        path: ':person',
        href: (application: string, person: string) => `/v2/applications/${application}/individual/${person}` as const,
        create: {
          path: 'create',
          href: (application: string, person: string) =>
            `/v2/applications/${application}/individual/${person}/create` as const,
        },
        asset: {
          path: ':asset',
          href: (application: string, person: string, asset: string) =>
            `/v2/applications/${application}/individual/${person}/${asset}` as const,
          kind: {
            path: ':kind',
            href: (application: string, person: string, asset: string, kind: string) =>
              `/v2/applications/${application}/individual/${person}/${asset}/${kind}` as const,
            edit: {
              path: 'edit',
              href: (application: string, person: string, asset: string, kind: string) =>
                `/v2/applications/${application}/individual/${person}/${asset}/${kind}/edit` as const,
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
      href: (application: string) => `/v2/applications/${application}/individual/references` as const,
      create: {
        path: 'create',
        href: (application: string) => `/v2/applications/${application}/individual/references/create` as const,
      },
      reference: {
        path: 'reference',
        href: (application: string, reference: string) =>
          `/v2/applications/${application}/individual/references/${reference}` as const,
      },
    },
    guarantor: {
      path: 'guarantor',
      href: (application?: string) => `/v2/applications/${application}/individual/guarantor` as const,
      roleTree: {
        path: 'role-tree',
        href: (application: string) => `/v2/applications/${application}/individual/role-tree` as const,
        structure: {
          path: ':structure',
          href: (application: string, structure: string) =>
            `/v2/applications/${application}/individual/role-tree/${structure}` as const,
          node: {
            path: ':node',
            href: (application: string, structure: string, node: string) =>
              `/v2/applications/${application}/individual/role-tree/${structure}/${node}` as const,
            personCreate: {
              path: 'person/create',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/individual/role-tree/${structure}/${node}/person/create` as const,
            },
            businessCreate: {
              path: 'business/create',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/individual/role-tree/${structure}/${node}/business/create` as const,
            },
            details: {
              path: 'details',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/individual/role-tree/${structure}/${node}/details` as const,
            },
            income: {
              path: 'income',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/individual/role-tree/${structure}/${node}/income` as const,
              person: {
                path: ':person',
                href: (application: string, structure: string, node: string, person: string) =>
                  `/v2/applications/${application}/individual/role-tree/${structure}/${node}/income/${person}` as const,
                create: {
                  path: 'create',
                  href: (application: string, structure: string, node: string, person: string) =>
                    `/v2/applications/${application}/individual/role-tree/${structure}/${node}/income/${person}/create` as const,
                },
                employment: {
                  path: 'employment',
                  href: (application: string, structure: string, node: string, person: string) =>
                    `/v2/applications/${application}/individual/role-tree/${structure}/${node}/income/${person}/create/employment` as const,
                  create: {
                    path: 'create',
                    href: (application: string, structure: string, node: string, person: string) =>
                      `/v2/applications/${application}/individual/role-tree/${structure}/${node}/income/${person}/create/employment/create` as const,
                  },
                  income: {
                    path: 'income',
                    href: (application: string, structure: string, node: string, person: string, income: string) =>
                      `/v2/applications/${application}/individual/role-tree/${structure}/${node}/income/${person}/create/employment/${income}` as const,
                  },
                },
                income: {
                  path: ':income',
                  href: (application: string, structure: string, node: string, person: string, income: string) =>
                    `/v2/applications/${application}/individual/role-tree/${structure}/${node}/income/${person}/${income}` as const,
                },
              },
            },
            assetsAndLiabilities: {
              path: 'assets-and-liabilities',
              href: (application?: string, structure?: string, node?: string) =>
                `/v2/applications/${application}/individual/role-tree/${structure}/${node}/assets-and-liabilities` as const,
              entity: {
                path: ':entity',
                href: (application: string, structure: string, node: string, entity: string) =>
                  `/v2/applications/${application}/individual/role-tree/${structure}/${node}/assets-and-liabilities/${entity}` as const,
                create: {
                  path: 'create',
                  href: (application: string, structure: string, node: string, entity: string) =>
                    `/v2/applications/${application}/individual/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create` as const,
                },
                asset: {
                  path: ':asset',
                  href: (application: string, structure: string, node: string, entity: string, asset: string) =>
                    `/v2/applications/${application}/individual/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create/${asset}` as const,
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
                      `/v2/applications/${application}/individual/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create/${asset}/${kind}` as const,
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
                        `/v2/applications/${application}/individual/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create/${asset}/${kind}/edit` as const,
                    },
                  },
                },
              },
            },
            expenses: {
              path: 'expenses',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/individual/role-tree/${structure}/${node}/expenses` as const,
              edit: {
                path: 'edit',
                href: (application: string, structure: string, node: string) =>
                  `/v2/applications/${application}/individual/role-tree/${structure}/${node}/expenses/edit` as const,
              },
            },
          },
        },
      },
      create: {
        path: 'create',
        href: (application: string) => `/v2/applications/${application}/individual/guarantor/create` as const,
        business: {
          path: 'business',
          href: (application: string) =>
            `/v2/applications/${application}/individual/guarantor/create/business` as const,
        },
        individual: {
          path: 'individual',
          href: (application: string) =>
            `/v2/applications/${application}/individual/guarantor/create/individual` as const,
        },
      },
      noGuarantor: {
        path: 'no-guarantor',
        href: (application: string) => `/v2/applications/${application}/individual/guarantor/no-guarantor` as const,
      },
    },
  },
};
