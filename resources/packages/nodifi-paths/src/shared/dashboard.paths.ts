export const dashboard = {
  dashboard: {
    path: 'dashboard',
    href: () => 'dashboard' as const,

    business: {
      path: 'business',
      href: () => '/dashboard/business' as const,

      pipelineSettlements: {
        path: 'pipeline-settlements',
        href: () => `/dashboard/business/pipeline-settlements` as const,
      },
    },

    introducer: {
      path: 'introducer',
      href: () => `/dashboard/introducer` as const,
    },
  },
} as const;
