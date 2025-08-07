export const paths = {
  home: {
    path: '/',
    href: () => '/',
  },
  login: {
    path: 'login',
    href: () => '/login',
  },
  forgotPassword: {
    path: 'forgot-password',
    href: () => '/forgot-password',
  },
  twoFactorAuthentication: {
    path: 'two-factor-authentication',
    href: () => '/two-factor-authentication',
  },
  twoFactorRecovery: {
    path: 'two-factor-recovery',
    href: () => '/two-factor-recovery',
  },
  twoFactorSetup: {
    path: 'two-factor-setup',
    href: () => '/two-factor-setup' as const,
  },
  twoFactorRecoveryCodes: {
    path: 'two-factor-recovery-codes',
    href: () => '/two-factor-recovery-codes' as const,
  },
  resetPassword: {
    path: 'reset-password/:token',
    href: (token: string, email: string) => `/reset-password/${token}?email=${encodeURIComponent(email)}` as const,
  },
  accountSetup: {
    path: 'account-setup/:token',
    href: (token: string, email: string) => `/account-setup/${token}?email=${encodeURIComponent(email)}` as const,
  },
  marketplace: {
    path: 'marketplace',
    href: () => '/marketplace' as const,
  },
  accountSettings: {
    path: 'account-settings',
    href: () => '/account-settings' as const,
    twoFactorSetup: {
      path: 'two-factor-setup',
      href: () => '/account-settings/two-factor-setup' as const,
    },
  },
  applications: {
    path: 'applications',
    href: () => '/applications' as const,

    create: {
      path: 'create',
      href: () => '/applications/create' as const,
    },
    application: {
      path: 'v2/applications/:application',
      href: (application: string) => `/v2/applications/${application}` as const,

      loanDetails: {
        path: 'loan-details',
        href: (application: string) => `/v2/applications/${application}/loan-details` as const,
      },
      servicing: {
        path: 'servicing',
        href: (application: string) => `/v2/applications/${application}/servicing` as const,
      },
      applicationDetails: {
        path: 'application',
        href: (application: string) => `/v2/applications/${application}/application` as const,
      },
      documents: {
        path: 'documents',
        href: (application: string) => `/v2/applications/${application}/documents` as const,
      },

      amortisation: {
        path: 'amortisation',
        href: (application: string) => `/v2/applications/${application}/amortisation` as const,
      },
      apiSubmissions: {
        path: 'api-submissions',
        href: (application: string) => `/v2/applications/${application}/api-submissions` as const,
      },
      entities: {
        path: 'entities',
        href: (application: string) => `/v2/applications/${application}/entities` as const,

        structure: {
          path: ':structure',
          href: (application: string, structure: string) =>
            `/v2/applications/${application}/entities/${structure}` as const,

          node: {
            path: ':node',
            href: (application: string, structure: string, node: string) =>
              `/v2/applications/${application}/entities/${structure}/${node}` as const,

            details: {
              path: 'details',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/entities/${structure}/${node}/details` as const,
            },
          },
        },
      },
      feasibility: {
        path: 'feasibility',
        href: (application: string) => `/v2/applications/${application}/feasibility` as const,
      },
      creditPapers: {
        path: 'credit-papers',
        href: (application: string) => `/v2/applications/${application}/credit-papers` as const,
      },
      loanCalculator: {
        path: 'loan-calculator',
        href: (application: string) => `/v2/applications/${application}/loan-calculator` as const,
      },
      cpdd: {
        path: 'cpdd',
        href: (application: string) => `/v2/applications/${application}/cpdd` as const,
      },
      bid: {
        path: 'bid',
        href: (application: string) => `/v2/applications/${application}/bid` as const,
      },
      generateDocuments: {
        path: 'generate-documents',
        href: (application: string) => `/v2/applications/${application}/generate-documents` as const,

        taxInvoiceRequest: {
          path: 'tax-invoice-request',
          href: (application: string) =>
            `/v2/applications/${application}/generate-documents/tax-invoice-request` as const,
        },
        brokerageOriginationFeeInvoice: {
          path: 'brokerage-origination-fee-invoice',
          href: (application: string) =>
            `/v2/applications/${application}/generate-documents/brokerage-origination-fee-invoice` as const,
        },
      },
      purchases: {
        path: 'purchases',
        href: (application: string) => `/v2/applications/${application}/purchases` as const,

        create: {
          path: 'create',
          href: (application: string) => `/v2/applications/${application}/purchases/create` as const,
        },
        security: {
          path: ':security',
          href: (application: string, security: string) =>
            `/v2/applications/${application}/purchases/${security}` as const,
        },
        policy: {
          path: 'policy',
          href: (application: string) => `/v2/applications/${application}/purchases/policy`,

          create: {
            path: 'create',
            href: (application: string) => `/v2/applications/${application}/purchases/policy/create`,
          },
          policy: {
            path: ':policy',
            href: (application: string, policy: string) => `/v2/applications/${application}/purchases/policy/${policy}`,
          },
        },
      },
      quotes: {
        path: 'quotes',
        href: (application: string) => `/v2/applications/${application}/quotes`,

        new: {
          path: 'new',
          href: (application: string) => `/v2/applications/${application}/quotes/new`,
        },
        quote: {
          path: ':quote',
          href: (application: string, quote: string) => `/v2/applications/${application}/quotes/${quote}`,
        },
      },
      submitToLender: {
        path: 'submit-to-lender',
        href: (application: string) => `/v2/applications/${application}/submit-to-lender`,
      },
      submissionAcknowledgements: {
        path: 'submission-acknowledgements',
        href: (application: string) => `/v2/applications/${application}/submission-acknowledgements`,
      },
      submitViaApi: {
        path: 'submit-via-api',
        href: (application: string) => `/v2/applications/${application}/submit-via-api`,

        submission: {
          path: ':submission',
          href: (application: string, submission: string) =>
            `/v2/applications/${application}/submit-via-api/${submission}`,
        },
      },
    },
  },
  creditPaper: {
    path: 'credit-paper',
    href: (application: string) => `/v2/applications/${application}/credit-paper`,

    create: {
      path: 'create',
      href: (application: string) => `/v2/applications/${application}/credit-paper/create`,
    },
  },
  afxReferrals: {
    path: 'afx-referrals',
    href: () => '/afx-referrals',

    referrals: {
      path: 'referrals',
      href: () => '/referrals',

      referral: {
        path: 'referrals/:referralId',
        href: (referralId: string) => `/afx-referrals/referrals/${referralId}`,
      },
    },
  },
  newReferral: {
    path: 'new-referral',
    href: () => '/new-referral',
  },
  quotes: {
    path: 'quotes',
    href: () => '/quotes',

    create: {
      path: 'create',
      href: () => '/quotes/create',
    },
    addQuote: {
      path: 'add-quote',
      href: () => '/quotes/add-quote',
    },
    wizard: {
      path: 'wizard',
      href: () => '/quotes/wizard',
    },
    createTemplate: {
      path: 'create/template',
      href: () => '/quotes/create/template',
    },
    loanCalculators: {
      path: 'loan-calculators',
      href: () => '/quotes/loan-calculators',

      calculator: {
        path: ':id',
        href: (id: string) => `/quotes/loan-calculators/${id}`,
      },
    },

    quote: {
      path: ':id',
      href: (id: string) => `/quotes/${id}`,

      edit: {
        path: 'edit',
        href: (id: string) => `/quotes/${id}/edit`,
      },
    },
  },
  brokerHub: {
    path: 'broker-hub',
    href: () => '/broker-hub',

    lmgAssetFinanceKnowledge: {
      path: 'lmg-asset-finance-knowledge',
      href: () => '/broker-hub/lmg-asset-finance-knowledge',
    },
    lmgCommercialFinanceKnowledge: {
      path: 'lmg-commercial-finance-knowledge',
      href: () => '/broker-hub/lmg-commercial-finance-knowledge',

      lmgAssetFinanceKnowledgeIndustry: {
        path: 'lmg-commercial-finance-industry',
        href: () => '/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry',

        industry: {
          path: ':industry',
          href: (industry: string) => `/broker-hub/lmg-commercial-finance-knowledge/${industry}`,
        },
      },
    },
    lenderResources: {
      path: 'lender-resources',
      href: () => '/broker-hub/lender-resources',

      lender: {
        path: ':lender',
        href: (lender: string) => `/broker-hub/lender-resources/${lender}`,
      },
    },
    brokerResources: {
      path: 'broker-resources',
      href: () => '/broker-hub/broker-resources',
    },
  },
  tools: {
    path: 'tools',
    href: () => '/tools',

    glassGuide: {
      path: 'glass-guide',
      href: () => '/tools/glass-guide',
    },
    abnLookup: {
      path: 'abr/search/abn',
      href: () => '/tools/abr/search/abn',
    },
    servicingCalculator: {
      path: 'servicing-calculator',
      href: () => '/tools/servicing-calculator',
    },
    ytdPayCalculator: {
      path: 'ytd-calculator',
      href: () => '/tools/ytd-calculator',
    },
    propertyDevelopmentFundingWorksheet: {
      path: 'property-development-funding-worksheet',
      href: () => '/tools/property-development-funding-worksheet',
    },
    weightedAverageLeaseExpiry: {
      path: 'weighted-average-lease-expiry',
      href: () => '/tools/weighted-average-lease-expiry',
    },
    statementOfPosition: {
      path: 'statement-of-position',
      href: () => '/tools/statement-of-position',
    },
    basCalculator: {
      path: 'bas-calculator',
      href: () => '/tools/bas-calculator',
    },
    equifax: {
      path: 'equifax',
      href: () => '/tools/equifax',

      scoreSeeker: {
        path: 'score-seeker',
        href: () => '/tools/equifax/score-seeker',
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/score-seeker/${id}`,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/score-seeker/edit',
        },
      },
      apply: {
        path: 'apply',
        href: () => '/tools/equifax/apply',
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/apply/${id}`,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/apply/edit',
        },
      },
      commercialApply: {
        path: 'commercial-apply',
        href: () => '/tools/equifax/commercial-apply',
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/commercial-apply/${id}`,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/commercial-apply/edit',
        },
      },
      ppsr: {
        path: 'ppsr',
        href: () => '/tools/equifax/ppsr',
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/ppsr/${id}`,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/ppsr/edit',
        },
      },
      beneficialOwner: {
        path: 'beneficial-owner',
        href: () => '/tools/equifax/beneficial-owner',
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/beneficial-owner/${id}`,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/beneficial-owner/edit',
        },
      },
      companyFileCurrent: {
        path: 'company-file-current',
        href: () => '/tools/equifax/company-file-current',
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/company-file-current/${id}`,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/company-file-current/edit',
        },
      },
    },
  },
  systemManagement: {
    path: 'system-management',
    href: () => '/system-management',
    integrations: {
      path: 'integrations',
      href: () => '/system-management/integrations',
    },
    groupSettings: {
      path: 'group-settings',
      href: () => '/system-management/group-settings',
    },
  },
  documentCollection: {
    path: 'document-collection',

    request: {
      path: ':hashId',
      href: (hashId: string) => `/document-collection/${hashId}`,

      subjects: {
        path: 'subjects/:subject/:documentType',
        href: (hashId: string, subject: string, documentType: string) =>
          `/document-collection/${hashId}/subjects/${subject}/${documentType}`,
      },
    },
  },
  bankStatements: {
    path: 'bank-statement-requests',

    request: {
      path: ':hashId',
      href: (hashId: string) => `/bank-statement-requests/${hashId}`,
    },
  },
} as const;
