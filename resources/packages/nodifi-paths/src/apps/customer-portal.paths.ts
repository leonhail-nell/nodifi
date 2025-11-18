import { accountPaths } from '../shared/account.paths';
import { authPaths } from '../shared/auth.paths';
import { createPaths } from '../types';

export const customerPortalPaths = createPaths({
  home: {
    path: '/',
    href: () => '/' as const,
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
        documentCollection: {
          path: 'document-collection',
          href: (applicationId: string) => `/applications/${applicationId}/individual/document-collection` as const,
        },
        bankStatements: {
          path: 'bank-statements',
          hash: {
            path: ':hash',
            href: (applicationId: string, hashId: string) =>
              `/applications/${applicationId}/individual/bank-statements/${hashId}` as const,
          },
        },
        guarantor: {
          path: 'guarantor',
          href: (application?: string) => `/applications/${application}/individual/guarantor` as const,
          roleTree: {
            path: 'role-tree',
            href: (application?: string) => `/applications/${application}/individual/guarantor/role-tree` as const,
            structure: {
              path: ':structure',
              href: (application?: string, structure?: string) =>
                `/applications/${application}/individual/guarantor/role-tree/${structure}` as const,
              node: {
                path: ':node',
                href: (application: string, structure: string, node: string) =>
                  `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}` as const,
                personCreate: {
                  path: 'person/create',
                  href: (application: string, structure: string, node: string) =>
                    `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/person/create` as const,
                },
                businessCreate: {
                  path: 'business/create',
                  href: (application: string, structure: string, node: string) =>
                    `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/business/create` as const,
                },
                details: {
                  path: 'details',
                  href: (application?: string, structure?: string, node?: string) =>
                    `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/details` as const,
                  person: {
                    path: 'person',
                    href: (application?: string, structure?: string, node?: string) =>
                      `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/details/person` as const,
                  },
                  business: {
                    path: 'business',
                    href: (application?: string, structure?: string, node?: string) =>
                      `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/details/business` as const,
                  },
                },
                income: {
                  path: 'income',
                  href: (application?: string, structure?: string, node?: string) =>
                    `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income` as const,
                  person: {
                    path: ':person',
                    href: (application?: string, structure?: string, node?: string, person?: string) =>
                      `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}` as const,
                    create: {
                      path: 'create',
                      href: (application?: string, structure?: string, node?: string, person?: string) =>
                        `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}/create` as const,
                    },
                    edit: {
                      path: ':income',
                      href: (application: string, structure: string, node: string, person: string, income: string) =>
                        `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}/${income}`,
                    },
                    income: {
                      path: ':income',
                      href: (application: string, structure: string, node: string, person: string, income: string) =>
                        `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/${person}/${income}` as const,
                    },
                  },
                  business: {
                    path: 'business',
                    href: (application?: string, structure?: string, node?: string) =>
                      `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/income/business` as const,
                  },
                },
                assetsAndLiabilities: {
                  path: 'assets-and-liabilities',
                  href: (application?: string, structure?: string, node?: string) =>
                    `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities` as const,
                  entity: {
                    path: ':entity',
                    href: (application: string, structure: string, node: string, entity: string) =>
                      `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}` as const,
                    create: {
                      path: 'create',
                      href: (application?: string, structure?: string, node?: string, entity?: string) =>
                        `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create` as const,
                    },
                    asset: {
                      path: ':asset',
                      href: (application: string, structure: string, node: string, entity: string, asset: string) =>
                        `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create/${asset}` as const,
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
                          `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/create/${asset}/${kind}` as const,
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
                            `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/assets-and-liabilities/${entity}/${asset}/${kind}/edit` as const,
                        },
                      },
                    },
                  },
                },
                expenses: {
                  path: 'expenses',
                  href: (application?: string, structure?: string, node?: string) =>
                    `/applications/${application}/individual/guarantor/role-tree/${structure}/${node}/expenses` as const,
                },
              },
            },
          },
          create: {
            path: 'create',
            href: (application?: string) => `/applications/${application}/individual/guarantor/create` as const,
            business: {
              path: 'business',
              href: (application?: string) =>
                `/applications/${application}/individual/guarantor/create/business` as const,
            },
            individual: {
              path: 'individual',
              href: (application?: string) =>
                `/applications/${application}/individual/guarantor/create/individual` as const,
            },
          },
          noGuarantor: {
            path: 'no-guarantor',
            href: (application?: string) => `/applications/${application}/individual/guarantor/no-guarantor` as const,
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
            documentCollection: {
              path: 'document-collection',
              href: (applicationId: string, structure: string) =>
                `/applications/${applicationId}/business/entities/${structure}/document-collection` as const,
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
  ...authPaths,
  ...accountPaths,
} as const);

export type CustomerPortalPaths = typeof customerPortalPaths;
