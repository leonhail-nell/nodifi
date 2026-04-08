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

      pipelineNotSettled: {
        path: 'pipeline-not-settled',
        href: () => `/dashboard/business/pipeline-not-settled` as const,
      },
    },

    broker: {
      path: 'broker',
      href: () => `/dashboard/broker` as const,

      pipelineSettlements: {
        path: 'pipeline-settlements',
        href: () => `/dashboard/broker/pipeline-settlements` as const,
      },

      pipelineNotSettled: {
        path: 'pipeline-not-settled',
        href: () => `/dashboard/broker/pipeline-not-settled` as const,
      },
    },

    introducer: {
      path: 'introducer',
      href: () => `/dashboard/introducer` as const,

      pipelineSettlements: {
        path: 'pipeline-settlements',
        href: () => `/dashboard/introducer/pipeline-settlements` as const,
      },

      pipelineNotSettled: {
        path: 'pipeline-not-settled',
        href: () => `/dashboard/introducer/pipeline-not-settled` as const,
      },
    },
  },
} as const;
