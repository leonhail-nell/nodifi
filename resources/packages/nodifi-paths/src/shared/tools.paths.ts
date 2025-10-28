export const tools = {
  tools: {
    path: 'tools',
    href: () => '/tools' as const,

    glassGuide: {
      path: 'glass-guide',
      href: () => '/tools/glass-guide' as const,
    },
    abnLookup: {
      path: 'abr/search/abn',
      href: () => '/tools/abr/search/abn' as const,
    },
    servicingCalculator: {
      path: 'servicing-calculator',
      href: () => '/tools/servicing-calculator' as const,
    },
    ytdPayCalculator: {
      path: 'ytd-calculator',
      href: () => '/tools/ytd-calculator' as const,
    },
    propertyDevelopmentFundingWorksheet: {
      path: 'property-development-funding-worksheet',
      href: () => '/tools/property-development-funding-worksheet' as const,
    },
    weightedAverageLeaseExpiry: {
      path: 'weighted-average-lease-expiry',
      href: () => '/tools/weighted-average-lease-expiry' as const,
    },
    statementOfPosition: {
      path: 'statement-of-position',
      href: () => '/tools/statement-of-position' as const,
    },
    basCalculator: {
      path: 'bas-calculator',
      href: () => '/tools/bas-calculator' as const,
    },
    equifax: {
      path: 'equifax',
      href: () => '/tools/equifax' as const,

      scoreSeeker: {
        path: 'score-seeker',
        href: () => '/tools/equifax/score-seeker' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/score-seeker/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: () => '/tools/equifax/score-seeker/edit' as const,
        },
      },
      apply: {
        path: 'apply',
        href: () => '/tools/equifax/apply' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/apply/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: () => '/tools/equifax/apply/edit' as const,
        },
      },
      commercialApply: {
        path: 'commercial-apply',
        href: () => '/tools/equifax/commercial-apply' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/commercial-apply/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: () => '/tools/equifax/commercial-apply/edit' as const,
        },
      },
      ppsr: {
        path: 'ppsr',
        href: () => '/tools/equifax/ppsr' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/ppsr/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: () => '/tools/equifax/ppsr/edit' as const,
        },
      },
      beneficialOwner: {
        path: 'beneficial-owner',
        href: () => '/tools/equifax/beneficial-owner' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/beneficial-owner/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: () => '/tools/equifax/beneficial-owner/edit' as const,
        },
      },
      companyFileCurrent: {
        path: 'company-file-current',
        href: () => '/tools/equifax/company-file-current' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/company-file-current/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: () => '/tools/equifax/company-file-current/edit' as const,
        },
      },
    },
  },
} as const;
