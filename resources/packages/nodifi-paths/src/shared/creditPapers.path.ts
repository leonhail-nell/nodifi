export const creditPapers = {
  creditPapers: {
    path: 'credit-papers',
    href: (application?: string) => `/applications/${application}/commercial/credit-papers` as const,
    creditPaper: {
      path: ':creditPaper',
      href: (application?: string, creditPaper?: string) =>
        `/applications/${application}/commercial/credit-papers/${creditPaper}` as const,
      existing: {
        path: 'existing',
        href: (application: string, creditPaper: string) =>
          `/applications/${application}/commercial/credit-papers/${creditPaper}/existing` as const,
      },
      edit: {
        path: 'edit',
        href: (application?: string, creditPaper?: string) =>
          `/applications/${application}/commercial/credit-papers/${creditPaper}/edit` as const,
      },
      export: {
        path: 'export',
        href: (application?: string, creditPaper?: string) =>
          `/applications/${application}/commercial/credit-papers/${creditPaper}/export` as const,
      },
    },
    noPrimaryEntity: {
      path: 'no-primary-entity',
      href: (application?: string) =>
        `/applications/${application}/commercial/credit-papers/no-primary-entity` as const,
    },
  },
} as const;
