export const guarantor = {
  guarantor: {
    path: 'guarantor',
    href: (application?: string) => `/v2/applications/${application}/individual/guarantor` as const,
    roleTree: {
      path: 'role-tree',
      href: (application?: string) => `/v2/applications/${application}/individual/guarantor/role-tree` as const,
      structure: {
        path: ':structure',
        href: (application?: string, structure?: string) =>
          `/v2/applications/${application}/individual/guarantor/role-tree/${structure}` as const,
        node: {
          path: ':node',
          href: (application: string, structure: string, node: string) =>
            `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}` as const,
          personCreate: {
            path: 'person/create',
            href: (application: string, structure: string, node: string) =>
              `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/person/create` as const,
          },
          businessCreate: {
            path: 'business/create',
            href: (application: string, structure: string, node: string) =>
              `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/business/create` as const,
          },
          details: {
            path: 'details',
            href: (application?: string, structure?: string, node?: string) =>
              `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/details` as const,
            person: {
              path: 'person',
              href: (application?: string, structure?: string, node?: string) =>
                `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/details/person` as const,
            },
            business: {
              path: 'business',
              href: (application?: string, structure?: string, node?: string) =>
                `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/details/business` as const,
            },
          },
          income: {
            path: 'income',
            href: (application?: string, structure?: string, node?: string) =>
              `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income` as const,
            person: {
              path: ':person',
              href: (application?: string, structure?: string, node?: string, person?: string) =>
                `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}` as const,
              create: {
                path: 'create',
                href: (application?: string, structure?: string, node?: string, person?: string) =>
                  `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}/create` as const,
              },
              employment: {
                path: 'employment',
                href: (application: string, structure: string, node: string, person: string) =>
                  `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}/create/employment` as const,
                create: {
                  path: 'create',
                  href: (application: string, structure: string, node: string, person: string) =>
                    `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}/create/employment/create` as const,
                },
                income: {
                  path: 'income',
                  href: (application: string, structure: string, node: string, person: string, income: string) =>
                    `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}/create/employment/${income}` as const,
                },
              },
              income: {
                path: ':income',
                href: (application: string, structure: string, node: string, person: string, income: string) =>
                  `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}/${income}` as const,
              },
            },
            business: {
              path: 'business',
              href: (application?: string, structure?: string, node?: string) =>
                `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/business` as const,
            },
          },
          assetsAndLiabilities: {
            path: 'assets-and-liabilities',
            href: (application?: string, structure?: string, node?: string) =>
              `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities` as const,
            entity: {
              path: ':entity',
              href: (application: string, structure: string, node: string, entity: string) =>
                `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}` as const,
              create: {
                path: 'create',
                href: (application?: string, structure?: string, node?: string, entity?: string) =>
                  `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create` as const,
              },
              asset: {
                path: ':asset',
                href: (application: string, structure: string, node: string, entity: string, asset: string) =>
                  `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create/${asset}` as const,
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
                    `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create/${asset}/${kind}` as const,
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
                      `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create/${asset}/${kind}/edit` as const,
                  },
                },
              },
            },
          },
          expenses: {
            path: 'expenses',
            href: (application?: string, structure?: string, node?: string) =>
              `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/expenses` as const,
            edit: {
              path: 'edit',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/expenses/edit` as const,
            },
          },
        },
      },
    },
    create: {
      path: 'create',
      href: (application?: string) => `/v2/applications/${application}/individual/guarantor/create` as const,
      business: {
        path: 'business',
        href: (application?: string) => `/v2/applications/${application}/individual/guarantor/create/business` as const,
      },
      individual: {
        path: 'individual',
        href: (application?: string) =>
          `/v2/applications/${application}/individual/guarantor/create/individual` as const,
      },
    },
    noGuarantor: {
      path: 'no-guarantor',
      href: (application?: string) => `/v2/applications/${application}/individual/guarantor/no-guarantor` as const,
    },
  },
} as const;
