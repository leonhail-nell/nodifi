export const QueryKeys = {
  users: {
    index: ['users'] as const,
    current: ['users', 'current-user'] as const,
  },
  applications: {
    index: ['applications'] as const,
    show: (application: string) => ['applications', application] as const,
    details: (application: string) => [...QueryKeys.applications.show(application), 'details'] as const,
    forms: {
      people: {
        all: (application: string) => [...QueryKeys.applications.show(application), 'forms', 'people'] as const,
        index: (application: string) => [...QueryKeys.applications.forms.people.all(application)] as const,
        applicants: (application: string) =>
          [...QueryKeys.applications.forms.people.all(application), 'applicants'] as const,
        orphanedPeople: (application: string) =>
          [...QueryKeys.applications.forms.people.all(application), 'orphaned-people'] as const,
        address: (application: string, occupancy: string) =>
          [...QueryKeys.applications.forms.people.all(application), 'address', occupancy] as const,
        show: (application: string, person: string) =>
          [...QueryKeys.applications.forms.people.all(application), person] as const,
        copyableAddresses: (application: string, person: string) =>
          [...QueryKeys.applications.forms.people.show(application, person), 'copyable-address'] as const,
        copyableAddressHistories: (application: string, person: string) =>
          [...QueryKeys.applications.forms.people.show(application, person), 'copyable-address-histories'] as const,
        addressesIndex: (application: string, person: string) =>
          [...QueryKeys.applications.forms.people.show(application, person), 'addresses'] as const,
        expensesAccommodation: (application: string, person: string) =>
          [...QueryKeys.applications.forms.people.show(application, person), 'expenses', 'accommodation'] as const,
        expensesLiving: (application: string, person: string) =>
          [...QueryKeys.applications.forms.people.show(application, person), 'expenses', 'living'] as const,
      },
      income: {
        all: (application: string) => [...QueryKeys.applications.show(application), 'forms', 'incomes'] as const,
      },
      assetAndLiabilities: {
        all: (application: string) =>
          [...QueryKeys.applications.show(application), 'forms', 'assets-liabilities'] as const,
      },
      roleTree: {
        all: (application: string) => [...QueryKeys.applications.show(application), 'forms', 'role-tree'] as const,
        businesses: (application: string) =>
          [...QueryKeys.applications.forms.roleTree.all(application), 'businesses', 'attached'] as const,
        people: (application: string) =>
          [...QueryKeys.applications.forms.roleTree.all(application), 'people', 'attached'] as const,
        guarantors: {
          all: (application: string) =>
            [...QueryKeys.applications.show(application), 'forms', 'role-tree', 'guarantors'] as const,
        },
        node: {
          show: (application: string, node: string) =>
            [...QueryKeys.applications.forms.roleTree.all(application), 'forms', 'role-tree', node] as const,
        },
      },
      commercialScenarios: {
        primary: (application: string) =>
          [...QueryKeys.applications.show(application), 'forms', 'commercial-scenarios', 'primary'] as const,
      },
    },
    enablement: {
      all: (application: string) => [...QueryKeys.applications.show(application), 'enablement'] as const,
      index: (application: string) => [...QueryKeys.applications.enablement.all(application)] as const,
      privacyPolicyRecipients: (application: string) =>
        [...QueryKeys.applications.enablement.all(application), 'privacy-policy-recipients'] as const,
      bankStatements: (application: string) =>
        [...QueryKeys.applications.enablement.all(application), 'bank-statements'] as const,
      individualDetails: (application: string) =>
        [...QueryKeys.applications.enablement.all(application), 'individual-details'] as const,
      documentCollection: (application: string) =>
        [...QueryKeys.applications.enablement.all(application), 'document-collection'] as const,
      clientPortal: (application: string) =>
        [...QueryKeys.applications.enablement.all(application), 'client-portal'] as const,
      quote: (application: string, quote: string) =>
        [...QueryKeys.applications.enablement.all(application), 'quotes', quote] as const,
    },
  },
  documentCollection: {
    index: ['document-collection'] as const,
    details: (document?: string) => [...QueryKeys.documentCollection.index, document, 'details'] as const,
  },
  bankStatements: {
    index: ['bank-statements'] as const,
    details: (bankStatement?: string) => [...QueryKeys.bankStatements.index, bankStatement, 'details'] as const,
  },
  accountSettings: {
    group: {
      theme: ['account-settings', 'group', 'theme'] as const,
    },
  },
};
