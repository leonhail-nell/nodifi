export const discovery = {
  discovery: {
    path: 'discovery',
    href: (application?: string) => `/applications/${application}/commercial/discovery` as const,
    roleTree: {
      path: 'role-tree',
      href: (application: string) => `/applications/${application}/commercial/discovery/role-tree` as const,
      structure: {
        path: ':structure',
        href: (application?: string, structure?: string) =>
          `/applications/${application}/commercial/discovery/role-tree/${structure}` as const,
        node: {
          path: ':node',
          href: (application?: string, structure?: string, node?: string) =>
            `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}` as const,
          details: {
            path: 'details',
            href: (application?: string, structure?: string, node?: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/details` as const,
            person: {
              path: 'person',
              href: (application?: string, structure?: string, node?: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/details/person` as const,
            },
            business: {
              path: 'business',
              href: (application?: string, structure?: string, node?: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/details/business` as const,
            },
          },
          businessDetails: {
            path: 'business-details',
            href: (application?: string, structure?: string, node?: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/business-details` as const,
          },
          financialData: {
            path: 'financial-data',
            href: (application?: string, structure?: string, node?: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/financial-data` as const,
          },
          financialDocumentImport: {
            path: 'financial-document-import',
            href: (application?: string, structure?: string, node?: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/financial-document-import` as const,
          },
          personCreate: {
            path: 'person/create',
            href: (application: string, structure: string, node: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/person/create` as const,
          },
          businessCreate: {
            path: 'business/create',
            href: (application: string, structure: string, node: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/business/create` as const,
          },
          financialAnalysis: {
            path: 'financial-analysis',
            href: (application: string, structure: string, node: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/financial-analysis` as const,
            profitability: {
              path: 'profitability',
              href: (application?: string, structure?: string, node?: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/financial-analysis/profitability` as const,
            },
            cashFlow: {
              path: 'cash-flow',
              href: (application: string, structure: string, node: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/financial-analysis/cash-flow` as const,
            },
            fundingDebtServicing: {
              path: 'funding-debt-servicing',
              href: (application: string, structure: string, node: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/financial-analysis/funding-debt-servicing` as const,
            },
            businessValue: {
              path: 'business-value',
              href: (application: string, structure: string, node: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/financial-analysis/business-value` as const,
            },
            industryAnalysis: {
              path: 'industry-analysis',
              href: (application: string, structure: string, node: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/financial-analysis/industry-analysis` as const,
            },
            observations: {
              path: 'observations',
              href: (application: string, structure: string, node: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/financial-analysis/observations` as const,
            },
          },
          income: {
            path: 'income',
            href: (application?: string, structure?: string, node?: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/income` as const,
            business: {
              path: 'business',
              href: (application?: string, structure?: string, node?: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/income/business` as const,
            },
            person: {
              path: ':person',
              href: (application?: string, structure?: string, node?: string, person?: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/income/${person}` as const,
              create: {
                path: 'create',
                href: (application?: string, structure?: string, node?: string, person?: string) =>
                  `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/income/${person}/create` as const,
              },
              employment: {
                path: 'employment',
                href: (application: string, structure: string, node: string, person: string) =>
                  `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/income/${person}/employment` as const,
                create: {
                  path: 'create',
                  href: (application: string, structure: string, node: string, person: string) =>
                    `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/income/${person}/employment/create` as const,
                },
                income: {
                  path: ':income',
                  href: (application: string, structure: string, node: string, person: string, income: string) =>
                    `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/income/${person}/employment/${income}` as const,
                },
              },
              income: {
                path: ':income',
                href: (application: string, structure: string, node: string, person: string, income: string) =>
                  `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/income/${person}/${income}` as const,
              },
            },
          },
          assetsAndLiabilities: {
            path: 'assets-and-liabilities',
            href: (application?: string, structure?: string, node?: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/assets-and-liabilities` as const,
            entity: {
              path: ':entity',
              href: (application: string, structure: string, node: string, entity: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/assets-and-liabilities/${entity}` as const,
              create: {
                path: 'create',
                href: (application?: string, structure?: string, node?: string, entity?: string) =>
                  `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create` as const,
              },
              asset: {
                path: ':asset',
                href: (application: string, structure: string, node: string, entity: string, asset: string) =>
                  `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/${asset}` as const,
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
                    `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/${asset}/${kind}` as const,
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
                      `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/${asset}/${kind}/edit` as const,
                  },
                },
              },
            },
          },
          expenses: {
            path: 'expenses',
            href: (application?: string, structure?: string, node?: string) =>
              `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/expenses` as const,
            edit: {
              path: 'edit',
              href: (application?: string, structure?: string, node?: string) =>
                `/applications/${application}/commercial/discovery/role-tree/${structure}/${node}/expenses/edit` as const,
            },
          },
        },
      },
      consolidatedGroup: {
        path: 'consolidated-group',
        href: (application?: string) =>
          `/applications/${application}/commercial/discovery/role-tree/consolidated-group` as const,
        financialData: {
          path: 'financial-data',
          href: (application: string) =>
            `/applications/${application}/commercial/discovery/role-tree/financial-data` as const,
        },
        financialAnalysis: {
          path: 'financial-analysis',
          href: (application: string) =>
            `/applications/${application}/commercial/discovery/role-tree/financial-analysis` as const,
          profitability: {
            path: 'profitability',
            href: (application?: string) =>
              `/applications/${application}/commercial/discovery/role-tree/consolidated-group/financial-analysis/profitability` as const,
          },
          cashFlow: {
            path: 'cash-flow',
            href: (application: string) =>
              `/applications/${application}/commercial/discovery/role-tree/consolidated-group/financial-analysis/cash-flow` as const,
          },
          fundingDebtServicing: {
            path: 'funding-debt-servicing',
            href: (application: string) =>
              `/applications/${application}/commercial/discovery/role-tree/consolidated-group/financial-analysis/funding-debt-servicing` as const,
          },
          businessValue: {
            path: 'business-value',
            href: (application: string) =>
              `/applications/${application}/commercial/discovery/role-tree/consolidated-group/financial-analysis/business-value` as const,
          },
          industryAnalysis: {
            path: 'industry-analysis',
            href: (application: string) =>
              `/applications/${application}/commercial/discovery/role-tree/consolidated-group/financial-analysis/industry-analysis` as const,
          },
          observations: {
            path: 'observations',
            href: (application: string) =>
              `/applications/${application}/commercial/discovery/role-tree/consolidated-group/financial-analysis/observations` as const,
          },
        },
      },
    },
    spvCreate: {
      path: 'spv/create',
      href: (application?: string) => `/applications/${application}/commercial/discovery/spv/create` as const,
      organisation: {
        path: 'organisation',
        href: (application?: string) =>
          `/applications/${application}/commercial/discovery/spv/create/organisation` as const,
      },
      individual: {
        path: 'individual',
        href: (application?: string) =>
          `/applications/${application}/commercial/discovery/spv/create/individual` as const,
      },
    },
    noPrimaryEntity: {
      path: 'no-primary-entity',
      href: (application?: string) => `/applications/${application}/commercial/discovery/no-primary-entity` as const,
    },
    orphans: {
      path: 'orphans',
      href: (application?: string) => `/applications/${application}/commercial/discovery/orphans` as const,
    },
  },
} as const;
