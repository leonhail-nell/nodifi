export const queryKeys = {
  users: {
    index: ['users'] as const,
    current: ['users', 'current-user'] as const,
  },
  applications: {
    index: ['applications'] as const,
    show: (application: string) => ['applications', application] as const,
    availableContacts: (application: string) =>
      [...queryKeys.applications.show(application), 'available-contacts'] as const,
    details: (application: string) => [...queryKeys.applications.show(application), 'details'] as const,
    forms: {
      all: (application: string) => [...queryKeys.applications.show(application), 'forms'] as const,
      enquiry: {
        all: (application: string) => [...queryKeys.applications.show(application), 'forms', 'enquiry'] as const,
      },
      people: {
        all: (application: string) => [...queryKeys.applications.show(application), 'forms', 'people'] as const,
        index: (application: string) => [...queryKeys.applications.forms.people.all(application)] as const,
        applicants: (application: string) =>
          [...queryKeys.applications.forms.people.all(application), 'applicants'] as const,
        orphanedPeople: (application: string) =>
          [...queryKeys.applications.forms.people.all(application), 'orphaned-people'] as const,
        address: (application: string, occupancy: string) =>
          [...queryKeys.applications.forms.people.all(application), 'address', occupancy] as const,
        show: (application: string, person: string) =>
          [...queryKeys.applications.forms.people.all(application), person] as const,
        copyableAddresses: (application: string, person: string) =>
          [...queryKeys.applications.forms.people.show(application, person), 'copyable-address'] as const,
        copyableAddressHistories: (application: string, person: string) =>
          [...queryKeys.applications.forms.people.show(application, person), 'copyable-address-histories'] as const,
        addressesIndex: (application: string, person: string) =>
          [...queryKeys.applications.forms.people.show(application, person), 'addresses'] as const,
        expensesAccommodation: (application: string, person: string) =>
          [...queryKeys.applications.forms.people.show(application, person), 'expenses', 'accommodation'] as const,
        expensesLiving: (application: string, person: string) =>
          [...queryKeys.applications.forms.people.show(application, person), 'expenses', 'living'] as const,
        businessDetails: (application: string, person: string) =>
          [...queryKeys.applications.forms.people.show(application, person), 'business-details'] as const,
      },
      income: {
        all: (application: string) => [...queryKeys.applications.show(application), 'forms', 'incomes'] as const,
      },
      assetAndLiabilities: {
        all: (application: string) =>
          [...queryKeys.applications.show(application), 'forms', 'assets-liabilities'] as const,
      },
      roleTree: {
        all: (application: string) => [...queryKeys.applications.show(application), 'forms', 'role-tree'] as const,
        businesses: (application: string) =>
          [...queryKeys.applications.forms.roleTree.all(application), 'businesses', 'attached'] as const,
        people: (application: string) =>
          [...queryKeys.applications.forms.roleTree.all(application), 'people', 'attached'] as const,
        guarantors: {
          all: (application: string) =>
            [...queryKeys.applications.show(application), 'forms', 'role-tree', 'guarantors'] as const,
        },
        node: {
          show: (application: string, node: string) =>
            [...queryKeys.applications.forms.roleTree.all(application), node] as const,
        },
        orphans: (application: string) =>
          [...queryKeys.applications.forms.roleTree.all(application), 'orphans'] as const,
      },
      commercialScenarios: {
        primary: (application: string) =>
          [...queryKeys.applications.show(application), 'forms', 'commercial-scenarios', 'primary'] as const,
      },
      expenses: {
        all: (application: string) => [...queryKeys.applications.show(application), 'forms', 'expenses'] as const,
        living: (application: string) => [...queryKeys.applications.forms.expenses.all(application), 'living'] as const,
      },
      calculators: {
        all: (application: string) => [...queryKeys.applications.show(application), 'forms', 'calculators'] as const,
        availableScorecards: (application: string) =>
          [...queryKeys.applications.show(application), 'forms', 'calculators', 'available-scorecards'] as const,
      },
    },
    enablement: {
      all: (application: string) => [...queryKeys.applications.show(application), 'enablement'] as const,
      index: (application: string) => [...queryKeys.applications.enablement.all(application)] as const,
      privacyPolicyRecipients: (application: string) =>
        [...queryKeys.applications.enablement.all(application), 'privacy-policy-recipients'] as const,
      bankStatements: (application: string) =>
        [...queryKeys.applications.enablement.all(application), 'bank-statements'] as const,
      individualDetails: (application: string) =>
        [...queryKeys.applications.enablement.all(application), 'individual-details'] as const,
      documentCollection: (application: string) =>
        [...queryKeys.applications.enablement.all(application), 'document-collection'] as const,
      clientPortal: (application: string) =>
        [...queryKeys.applications.enablement.all(application), 'client-portal'] as const,
      quote: (application: string, quote: string) =>
        [...queryKeys.applications.enablement.all(application), 'quotes', quote] as const,
    },
  },
  documentCollection: {
    index: ['document-collection'] as const,
    details: (document?: string) => [...queryKeys.documentCollection.index, document, 'details'] as const,
  },
  bankStatements: {
    index: ['bank-statements'] as const,
    details: (bankStatement?: string) => [...queryKeys.bankStatements.index, bankStatement, 'details'] as const,
  },
  accountSettings: {
    group: {
      theme: ['account-settings', 'group', 'theme'] as const,
    },
  },
};
