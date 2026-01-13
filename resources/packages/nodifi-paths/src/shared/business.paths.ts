export const business = {
  business: {
    path: 'business',
    href: (application: string) => `/v2/applications/${application}/business`,
    entityStructure: {
      path: 'entity-structure',
      href: (application?: string) => `/v2/applications/${application}/business/entity-structure`,
      roleTree: {
        path: 'role-tree',
        href: (application: string) => `/v2/applications/${application}/business/entity-structure/role-tree`,
        structure: {
          path: ':structure',
          href: (application?: string, structure?: string) =>
            `/v2/applications/${application}/business/entity-structure/role-tree/${structure}`,
          node: {
            path: ':node',
            href: (application: string, structure: string, node: string) =>
              `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}`,
            personCreate: {
              path: 'person/create',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/person/create`,
            },
            businessCreate: {
              path: 'business/create',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/business/create`,
            },
            details: {
              path: 'details',
              href: (application?: string, structure?: string, node?: string) =>
                `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/details`,
              person: {
                path: 'person',
                href: (application?: string, structure?: string, node?: string) =>
                  `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/details/person`,
              },
              business: {
                path: 'business',
                href: (application?: string, structure?: string, node?: string) =>
                  `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/details/business`,
              },
            },
            income: {
              path: 'income',
              href: (application?: string, structure?: string, node?: string) =>
                `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/income`,
              business: {
                path: 'business',
                href: (application?: string, structure?: string, node?: string) =>
                  `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/income/business`,
              },
              person: {
                path: ':person',
                href: (application?: string, structure?: string, node?: string, person?: string) =>
                  `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/income/${person}`,
                create: {
                  path: 'create',
                  href: (application?: string, structure?: string, node?: string, person?: string) =>
                    `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/income/${person}/create`,
                },
                employment: {
                  path: 'employment',
                  href: (application: string, structure: string, node: string, person: string) =>
                    `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/income/${person}/employment`,
                  create: {
                    path: 'create',
                    href: (application: string, structure: string, node: string, person: string) =>
                      `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/income/${person}/employment/create`,
                  },
                  income: {
                    path: ':income',
                    href: (application: string, structure: string, node: string, person: string, income: string) =>
                      `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/income/${person}/employment/${income}`,
                  },
                },
                income: {
                  path: ':income',
                  href: (application: string, structure: string, node: string, person: string, income: string) =>
                    `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/income/${person}/${income}`,
                },
              },
            },
            assetsAndLiabilities: {
              path: 'assets-and-liabilities',
              href: (application?: string, structure?: string, node?: string) =>
                `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/assets-and-liabilities`,
              entity: {
                path: ':entity',
                href: (application: string, structure: string, node: string, entity: string) =>
                  `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/assets-and-liabilities/${entity}`,
                create: {
                  path: 'create',
                  href: (application?: string, structure?: string, node?: string, entity?: string) =>
                    `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create`,
                },
                asset: {
                  path: ':asset',
                  href: (application: string, structure: string, node: string, entity: string, asset: string) =>
                    `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/${asset}`,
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
                      `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/${asset}/${kind}`,
                    edit: {
                      path: 'edit',
                      href: (
                        application?: string,
                        structure?: string,
                        node?: string,
                        entity?: string,
                        asset?: string,
                        kind?: string
                      ) =>
                        `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/${asset}/${kind}/edit`,
                    },
                  },
                },
              },
            },
            expenses: {
              path: 'expenses',
              href: (application?: string, structure?: string, node?: string) =>
                `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/expenses`,
              edit: {
                path: 'edit',
                href: (application: string, structure: string, node: string) =>
                  `/v2/applications/${application}/business/entity-structure/role-tree/${structure}/${node}/expenses/edit`,
              },
            },
          },
        },
      },
      create: {
        path: 'create',
        href: (application?: string) => `/v2/applications/${application}/business/entity-structure/create`,
        business: {
          path: 'business',
          href: (application: string) => `/v2/applications/${application}/business/entity-structure/create/business`,
        },
        individual: {
          path: 'individual',
          href: (application: string) => `/v2/applications/${application}/business/entity-structure/create/individual`,
        },
      },
      addPrimaryBorrower: {
        path: 'add-primary-borrower',
        href: (application?: string) =>
          `/v2/applications/${application}/business/entity-structure/add-primary-borrower`,
      },
      orphans: {
        path: 'orphans',
        href: (application?: string) => `/v2/applications/${application}/business/entity-structure/orphans`,
      },
    },
    references: {
      path: 'references',
      href: (application?: string) => `/v2/applications/${application}/business/references`,
      create: {
        path: 'create',
        href: (application?: string) => `/v2/applications/${application}/business/references/create`,
      },
      reference: {
        path: ':reference',
        href: (application?: string, reference?: string) =>
          `/v2/applications/${application}/business/references/${reference}`,
      },
    },
  },
} as const;
