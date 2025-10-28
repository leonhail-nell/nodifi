export const quotes = {
  quotes: {
    path: 'quotes',
    href: () => '/quotes' as const,

    create: {
      path: 'create',
      href: () => '/quotes/create' as const,
    },
    addQuote: {
      path: 'add-quote',
      href: () => '/quotes/add-quote' as const,
    },
    wizard: {
      path: 'wizard',
      href: () => '/quotes/wizard' as const,
    },
    createTemplate: {
      path: 'create/template',
      href: () => '/quotes/create/template' as const,
    },
    loanCalculators: {
      path: 'loan-calculators',
      href: () => '/quotes/loan-calculators' as const,

      calculator: {
        path: ':id',
        href: (id: string) => `/quotes/loan-calculators/${id}` as const,
      },
    },

    quote: {
      path: ':id',
      href: (id?: string) => `/quotes/${id}` as const,

      edit: {
        path: 'edit',
        href: (id: string) => `/quotes/${id}/edit` as const,
      },
    },
  },
} as const;
