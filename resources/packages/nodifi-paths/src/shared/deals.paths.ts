export const deals = {
  deals: {
    path: 'deals',
    href: () => '/deals' as const,
    create: {
      path: 'create',
      href: () => '/deals/create' as const,
    },
    deal: {
      path: ':deal',
      href: (deal: string) => `/deals/${deal}` as const,
      enquirySummary: {
        path: 'enquiry-summary',
        href: (deal: string) => `/deals/${deal}/enquiry-summary` as const,
      },
    },
  },
} as const;
